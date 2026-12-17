<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Community;
use App\Models\CommunityUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        $communities = Community::where('is_reviewed', true)->get();
        $userCommunities = CommunityUser::where('user_id', auth()->id())->pluck('community_id')->toArray();

        return view('community', compact('communities', 'userCommunities'));
    }

    public function join(Request $request)
    {
        if (!auth()->check()) {
            return redirect(route('login'));
        }

        $request->validate([
            'community_id' => 'required|numeric',
        ]);

        if (!Community::where('id', $request['community_id'])->where('is_reviewed', true)->exists()) {
            return redirect(route('community'));
        }

        if (CommunityUser::where('user_id', auth()->id())->where('community_id', $request['community_id'])->exists()) {
            return redirect(route('community'));
        }

        $communityUser = new CommunityUser;
        $communityUser->user_id = auth()->id();
        $communityUser->community_id = $request['community_id'];

        $communityUser->save();

        return redirect()->back();
    }

    public function show(Request $request)
    {
        $id = $request->route('id');
        if (auth()->check() && auth()->user()->role > 0) {
            $community = Community::withCount('users')->findOrFail($id);
        } else {
            $community = Community::withCount('users')->where('is_reviewed', true)->findOrFail($id);
        }

        $joined = auth()->check() && CommunityUser::query()
                ->where('user_id', auth()->id())
                ->where('community_id', $community->getKey())
                ->exists();

        $referredById = $request->query('user') ?? $request->route('referred');
        $idInCommunity = CommunityUser::where('user_id', $referredById)
            ->where('community_id', $community->id)->exists();

        $referredBy = null;
        if ($idInCommunity) {
            $referredBy = $referredById !== null
                ? User::query()->find($referredById)
                : null;
        }
        $lastPost = $community->posts()->latest()->first();

        $donationsForCommunity = fn(Builder $query): Builder => $query->where('community_id', $community->id);

        $animals = Animal::query()
            ->whereHas('donations', $donationsForCommunity)
            ->withCount(['donations as quantity' => $donationsForCommunity])
            ->get();


        return view('community-show', compact('community', 'joined', 'referredBy', 'lastPost', 'animals'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'name' => 'string|nullable',
            'founder' => 'string|nullable',
            'goal-min' => 'numeric|nullable',
            'goal-max' => 'numeric|nullable',
            'members-min' => 'numeric|nullable',
            'members-max' => 'numeric|nullable',
        ]);

        $communities = Community::where(function ($query) use ($request) {
            if ($request->filled('name')) {
                $query->where('name', 'like', '%' . $request->name . '%');
            }

            if ($request->filled('founder')) {
                $query->where('founder', 'like', '%' . $request->founder . '%');
            }

            if ($request->filled('goal-min')) {
                $query->where('goal', '>=', $request->input('goal-min'));
            }
            if ($request->filled('goal-max')) {
                $query->where('goal', '<=', $request->input('goal-max'));
            }
            if ($request->filled('members-min')) {

                $allowedCommunities = CommunityUser::query()
                    ->select('community_id')
                    ->groupBy('community_id')
                    ->havingRaw('COUNT(*) >= ?', [(int)$request->input('members-min')]);

                $query->whereIn('id', $allowedCommunities);
            }
            if ($request->filled('members-max')) {
                $allowedCommunities = CommunityUser::query()
                    ->select('community_id')
                    ->groupBy('community_id')
                    ->havingRaw('COUNT(*) <= ?', [(int)$request->input('members-max')]);

                $query->whereIn('id', $allowedCommunities);
            }
            $query->where('is_reviewed', true);
        })->get();

        $userCommunities = CommunityUser::where('user_id', auth()->id())->pluck('community_id')->toArray();

        return view('community', compact('communities', 'userCommunities'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        return view('community-create');
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect(route('login'));
        }
        $request->validate([
            'name' => 'required|string|max:18',
            'description' => 'required|string',
            'funding_purpose' => 'required|string',
            'goal' => 'required|numeric|min:0',
            'max_members' => 'nullable|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $community = new Community;
        $community->name = $request->name;
        $community->description = $request->description;
        $community->funding_purpose = $request->funding_purpose;
        $community->goal = $request->goal;
        if ($request->filled('max_members')) {
            $community->max_members = $request->max_members;
        }
        $community->progress = 0;
        $community->user_id = auth()->id();
        $community->image = $request->file('image')->store('posts', 'public');
        $community->is_reviewed = false;

        $community->save();

        $community->users()->attach(auth()->id());

        return redirect()->route('community');
    }
}
