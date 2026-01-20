<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post_RBM;
use Illuminate\Http\Request;

class DataViewController extends Controller
{
    public function index()
    {
        $users = User::all();
        $posts = Post_RBM::with('user')->get();

        return view('data-view', compact('users', 'posts'));
    }
}
