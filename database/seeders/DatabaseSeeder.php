<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Admin account
    User::create([
        'name' => 'Admin Alaisya',
        'email' => 'admin@alaisya.com',
        'password' => bcrypt('password'),
        'is_admin' => true,
    ]);

    // Normal user account
    User::create([
        'name' => 'Reader',
        'email' => 'user@alaisya.com',
        'password' => bcrypt('password'),
        'is_admin' => false,
    ]);

    $this->call([
        BookSeeder::class,
        AuthorSeeder::class,
        ArticleSeeder::class,
        CommentSeeder::class,
        ReviewSeeder::class,
    ]);
}
}
