<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\CommunityUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    private const COMMUNITIES = [
        'team-plastic' => [
            'slug' => 'team-plastic',
            'name' => 'Team Plastic',
            'members' => 30,
            'goal' => 10000,
            'raised' => 5000,
            'monthly_support' => '€15 per month',
            'description' => 'Help keep plastic out of our oceans and protect the wildlife that calls them home.',
        ],
        'team-turtle' => [
            'slug' => 'team-turtle',
            'name' => 'Team Turtle',
            'members' => 54,
            'goal' => 40000,
            'raised' => 20000,
            'monthly_support' => '€10 per month',
            'description' => 'Give sea turtles a safer ocean by protecting nesting beaches and reducing ocean waste.',
        ],
        'clear-the-bottles' => [
            'slug' => 'clear-the-bottles',
            'name' => 'Clear the bottles',
            'members' => 2,
            'goal' => 5000,
            'raised' => 2500,
            'monthly_support' => '€5 per month',
            'description' => 'Join a small team turning bottle waste into a cleaner coastline.',
        ],
        'james-team' => [
            'slug' => 'james-team',
            'name' => 'James’ Team',
            'members' => 90,
            'goal' => 1000000,
            'raised' => 500000,
            'monthly_support' => '€20 per month',
            'description' => 'Work together to fund lasting ocean conservation projects around the world.',
        ],
        'team-whale' => [
            'slug' => 'team-whale',
            'name' => 'Team Whale',
            'members' => 152,
            'goal' => 5100000,
            'raised' => 2550000,
            'monthly_support' => '€15 per month',
            'description' => 'Support healthy waters where whales and other marine life can thrive.',
        ],
    ];

    public function index(Request $request): View
    {
        return view('community', [
            'communities' => array_values(self::COMMUNITIES),
            'joinedCommunities' => $request->session()->get('joined_communities', []),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        abort_unless(isset(self::COMMUNITIES[$slug]), 404);

        return view('community-show', [
            'community' => self::COMMUNITIES[$slug],
            'joined' => in_array($slug, $request->session()->get('joined_communities', []), true),
        ]);
    }

    public function joinDemo(Request $request, string $slug): RedirectResponse
    {
        abort_unless(isset(self::COMMUNITIES[$slug]), 404);

        $joinedCommunities = $request->session()->get('joined_communities', []);
        $joinedCommunities[] = $slug;
        $request->session()->put('joined_communities', array_values(array_unique($joinedCommunities)));

        return redirect()->route('community.show', $slug);
    }

    public function join(Request $request): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect(route('login'));
        }

        $request->validate([
            'community_id' => 'required|numeric',
        ]);

        Community::findOrFail($request['community_id']);

        if (CommunityUser::where('user_id', auth()->id())->where('community_id', $request['community_id'])->exists()) {
            return redirect(route('community'));
        }

        $communityUser = new CommunityUser;
        $communityUser->user_id = auth()->id();
        $communityUser->community_id = $request['community_id'];

        $communityUser->save();

        return redirect()->back();
        // Do something with the joined community, e.g., add the user to the community
    }
}
