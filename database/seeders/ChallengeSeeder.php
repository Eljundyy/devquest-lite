<?php

namespace Database\Seeders;

use App\Models\Challenge;
use Illuminate\Database\Seeder;

class ChallengeSeeder extends Seeder
{
    public function run(): void
    {
        $challenges = [
            // ---- Easy (10 poin) ----
            ['Hello PHP', 'Easy', 10,
                'Which PHP statement prints text to the screen? Answer with one word.', 'echo'],
            ['PHP Variable Symbol', 'Easy', 10,
                'Which symbol does every PHP variable name start with?', '$'],
            ['Array Length', 'Easy', 10,
                'Which PHP function returns the number of items in an array?', 'count'],
            ['SQL Read Data', 'Easy', 10,
                'Which SQL keyword is used to retrieve data from a table?', 'SELECT'],

            // ---- Medium (20 poin) ----
            ['Hyperlink Tag', 'Medium', 20,
                'Which HTML tag creates a hyperlink? Write only the tag name, without angle brackets.', 'a'],
            ['Modulo', 'Medium', 20,
                'What is the result of 10 % 3 in PHP?', '1'],
            ['Remove Duplicates', 'Medium', 20,
                'Which SQL keyword removes duplicate rows from a SELECT result?', 'DISTINCT'],
            ['New Migration', 'Medium', 20,
                'Complete the command: php artisan make:___ create_posts_table', 'migration'],

            // ---- Hard (30 poin) ----
            ['One To Many', 'Hard', 30,
                'In Eloquent, which method defines a one-to-many relationship?', 'hasMany'],
            ['Decode JSON', 'Hard', 30,
                'Which PHP function converts a JSON string into a PHP array or object?', 'json_decode'],
        ];

        foreach ($challenges as [$title, $difficulty, $points, $description, $answer]) {
            // updateOrCreate: if the title already exists, update it.
            // Otherwise create it. So running this twice never duplicates.
            Challenge::updateOrCreate(
                ['title' => $title],
                [
                    'description'    => $description,
                    'difficulty'     => $difficulty,
                    'points'         => $points,
                    'correct_answer' => $answer,
                ]
            );
        }
    }
}