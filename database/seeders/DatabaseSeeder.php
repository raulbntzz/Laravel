<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = User::factory(10)->create();
        $posts = Post::factory(20)->recycle($users)->create();
        Comment::factory(50)->recycle($users)->recycle($posts)->create();
    }
}
