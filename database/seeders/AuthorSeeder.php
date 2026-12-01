<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => "Yurika Fauzia Wardhani, S.Psi., M.Psi., Psikolog",
                'field' => "Psikolog Klinis, Akademisi, Peneliti Kesehatan Masyarakat & Trainer",
                'bio' => "Yurika Fauzia Wardhani adalah seorang psikolog klinis, akademisi, peneliti, sekaligus praktisi pengembangan diri.",
                'books' => 3,
                'initials' => "YFW",
                'image' => "images/authors/yurika_fauzia_wardhani.jpeg",
            ],
            [
                'name' => "Syamsul Huda, S.Psi., M.Psi., Psikolog",
                'field' => "Psikolog Klinis, Konsultan Personal, Terapis & Trainer",
                'bio' => "Huda Samudera adalah seorang psikolog klinis, terapis, hipnoterapis, serta trainer pengembangan diri yang memiliki pengalaman lebih dari dua dekade dalam mendampingi individu maupun organisasi.",
                'books' => 0,
                'initials' => "SH",
                'image' => "images/authors/syamsul_hadi.jpeg",
            ]
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}