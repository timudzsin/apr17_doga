<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Word;

class WordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Word::create([
            'eng' => 'fish',
            'hun' => 'hal',
            'theme_id' => 1,
        ]);
        Word::create([
            'eng' => 'dog',
            'hun' => 'kutya',
            'theme_id' => 1,
        ]);
        Word::create([
            'eng' => 'cat',
            'hun' => 'macska',
            'theme_id' => 1,
        ]);
        Word::create([
            'eng' => 'pen',
            'hun' => 'toll',
            'theme_id' => 2,
        ]);
        Word::create([
            'eng' => 'watch',
            'hun' => 'karóra',
            'theme_id' => 2,
        ]);
        Word::create([
            'eng' => 'door',
            'hun' => 'ajtó',
            'theme_id' => 2,
        ]);
        Word::create([
            'eng' => 'tree',
            'hun' => 'fa',
            'theme_id' => 3,
        ]);
        Word::create([
            'eng' => 'bush',
            'hun' => 'bokor',
            'theme_id' => 3,
        ]);
        Word::create([
            'eng' => 'grass',
            'hun' => 'fű',
            'theme_id' => 3,
        ]);
    }
}
