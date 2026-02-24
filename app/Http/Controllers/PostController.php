<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string',
            'category' => 'required|string',
        ]);

        // Debug: Check what content is being received
        Log::info('Post Content Received:', ['content' => $request['content']]);
        // dd('here');

        try {
            $title = $validated['title'];
            // Create the post
            $post = Post::create([
                'title' => $validated['title'],
                'status' => $validated['status'],
                'category' => $validated['category'],
                'slug' => Str::slug($title),
                'content' => $request['content'], // Saves HTML with <img> tags
            ]);

            Log::info('Post Created Successfully:', ['id' => $post->id]);

            return redirect()->route('home')
                ->with('success', 'Post created successfully!');
        } catch (\Exception $e) {
            Log::error('Post Creation Failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to create post: ' . $e->getMessage());
        }
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->first();
        // return $post;
        return view('post.show', ['post' => $post]);
    }
}
