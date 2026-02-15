<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\GroqService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $aiService;

    // Inject the AIService we made in Exercise 2
    public function __construct(GroqService $aiService)
    {
        $this->aiService = $aiService;
    }

    // Show the form
    public function create()
    {
        return view('posts.create');
    }

    // Handle the form submission and generate content
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'topic' => 'required|string|max:255',
        ]);

        // 2. Call the AI (Build a prompt)
        $prompt = "Write a short, engaging blog post about the topic: " . $request->topic;

        try {
            $generatedBody = $this->aiService->chat($prompt);
        } catch (\Exception $e) {
            return back()->with('error', 'AI generation failed: ' . $e->getMessage());
        }

        // 3. Save to Database
        $post = Post::create([
            'title' => $request->topic,
            'body' => $generatedBody,
            'is_ai_generated' => true,
        ]);

        // 4. Redirect to show the post
        return redirect()->route('posts.show', $post->id)->with('success', 'Blog post generated!');
    }

    // Show a specific post
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }
}
