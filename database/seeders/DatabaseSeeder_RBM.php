<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post_RBM;
use Database\Factories\UserFactory_RBM;
use Database\Factories\PostFactory_RBM;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder_RBM extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear 1 usuario administrador
        $admin = (new UserFactory_RBM())->admin()->active()->create([
            'name' => 'Administrador RBM',
            'username' => 'admin_rbm',
            'email' => 'admin@rbm.com',
        ]);

        // Crear 4 usuarios regulares
        $users = (new UserFactory_RBM())->count(4)->create();

        // Crear 3 publicaciones por cada usuario
        $allUsers = User::all();
        foreach ($allUsers as $user) {
            (new PostFactory_RBM())->count(3)->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
