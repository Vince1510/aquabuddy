<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityUser;
use Illuminate\Http\Request;
use function Laravel\Prompts\title;

class CommunityController extends Controller
{
    public function index()
    {
        $communities = Community::all();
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

        Community::findOrFail($request['community_id']);

        if (CommunityUser::where('user_id', auth()->id())->where('community_id', $request['community_id'])->exists()) {
            return redirect(route('community'));
        }

        $communityUser = new CommunityUser();
        $communityUser->user_id = auth()->id();
        $communityUser->community_id = $request['community_id'];

        $communityUser->save();
        return redirect()->back();


    }

    public function show(Request $request)
    {
        $id = $request->route('id');

        $community = Community::findOrFail($id);

        $joined = in_array($id, $request->session()->get('joined_communities', []), true);

        return view('community-show', compact('community', 'joined'));
    }


    public function search(Request $request)
    {
        $request->validate([
            'name' => 'string|nullable',
            'founder' => 'string|nullable',
            'goal-min' => 'numeric|nullable',
            'goal-max' => 'numeric|nullable',
            'members-min' => 'numeric|nullable',
            'members-max' => 'numeric|nullable'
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
        })->get();

        $userCommunities = CommunityUser::where('user_id', auth()->id())->pluck('community_id')->toArray();
        return view('community', compact('communities', 'userCommunities'));
    }
}
