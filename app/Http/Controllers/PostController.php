<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostNotification;

class PostController extends Controller
{
    public function index()
    {
        $posts = auth()->user()->posts()->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(StorePostRequest $request)
    {
        
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $post = Post::create($data);
        
        if ($post->published_at) {
            event(new \App\Events\PostPublished($post));
        }

        $authorId = $post->user_id;

        $recipients = User::where('id', '!=', $authorId)->get();

        foreach ($recipients as $user) {

            $user->notify(new PostNotification($post));
        }

        return redirect()->route('posts.index')->with('success', __('posts.created'));
        
    }

    public function show(Post $post)
    {   

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        
        $post->update($request->validated());

        return redirect()->route('posts.index', $post)->with('success', __('posts.updated'));
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', __('posts.deleted'));
    }

}
