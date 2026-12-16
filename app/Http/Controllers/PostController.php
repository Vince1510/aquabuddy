<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Str;
use Symfony\Component\Uid\DependencyInjection\RemoveUuid47TransformerPass;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $communityId = $request->route('id');
        $posts = Post::where('community_id', $communityId)->get();
        if (!$posts->isEmpty()) {
            return view('posts', compact('posts'));
        } else return redirect(route('community.show', $communityId));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $communityId = $request->route('id');
        $community = Community::where('id', $communityId)->firstOrFail();
        if (!Auth::check() || $community->user_id !== Auth::id()) {
            return redirect()->route('community.show', $community->id);
        } else {
            return view('posts-create', compact('community'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $communityId = $request->route('id');
        $community = Community::firstWhere('id', $communityId);
        if (Auth::check() && $community->user_id === Auth::id()) {
            $validated = $request->validate([
                'title' => 'required|max:100',
                'content' => 'required'
            ]);

            $newPost = Post::create([
                'community_id' => $communityId,
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'content' => $validated['content'],
            ]);

            return redirect()->route('community.posts.show', ['id' => $communityId, 'postId' => $newPost]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post, Request $request)
    {
        $previousRequest = Request::create(url()->previous());
        $routeName = app('router')->getRoutes()->match($previousRequest)->getName();
        if (Str::contains($routeName, 'posts')) {
            $routeName = 'all posts';
        } else {
            $routeName = 'community';
        }
        $post = Post::firstWhere('id', $request->route('postId'));
        return view('posts-show', compact('post', 'routeName'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $post = Post::firstWhere('id', $request->route('postId'));

        if (Auth::check() && $post->community->user_id === Auth::id()) {
            $post->delete();
        }
        return redirect()->route('community.posts', $post->community->user_id);
    }
}
