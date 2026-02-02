<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostRBMController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'comments.user'])
            ->latest()
            ->get();

        return view('posts_rbm', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::with(['user', 'comments.user'])
            ->findOrFail($id);

        return view('post_detail_rbm', compact('post'));
    }
}
