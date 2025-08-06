<?php

namespace App\Http\Controllers\Post;

use App\Models\Post;
use App\Models\ScheduledPost;
use App\Models\SocialAccount;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('scheduledPosts.socialAccount')
            ->where('user_id', Auth::id())->latest()->get();
        return inertia('posts/Index', compact('posts'));
    }

    public function create()
    {
        $socialAccounts = Auth::user()->socialAccounts()->get();
        return inertia('posts/Create', compact('socialAccounts'));
    }


    public function store(Request $request)
    {
        Log::info(
            'Storing a new post',
            [
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
            'media_path' => $request->file('media_path')?->getClientOriginalName(),
            'platforms' => $request->input('platforms'),
            'scheduled_at' => $request->input('scheduled_at'),
            ]
        );
        $request->validate(
            [
            'content' => 'nullable|string',
            'media_path' => 'nullable|file|image|max:2048',
            'platforms' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
            ]
        );

        $post = Post::create(
            [
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
            'media_path' => $request->file('media_path')?->store('posts', 'public'),
            'scheduled_at' => $request->input('scheduled_at'),
            ]
        );

        foreach ($request->input('platforms') as $accountId) {
            ScheduledPost::create(
                [
                'post_id' => $post->id,
                'social_account_id' => $accountId,
                'status' => 'pending',
                ]
            );
        }

        return redirect()->route('posts.index')->with('success', 'Post scheduled successfully.');
    }
}
