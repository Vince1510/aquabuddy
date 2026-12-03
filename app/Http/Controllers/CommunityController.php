<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityUser;
use Illuminate\Http\Request;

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
        // Do something with the joined community, e.g., add the user to the community
    }


}
