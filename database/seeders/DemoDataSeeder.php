<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Make sure the admin and the challenges exist first.
        $this->call([AdminSeeder::class, ChallengeSeeder::class]);

        // Each student: name, email, and answers (challenge title => answer).
        // Some answers are deliberately wrong so the history looks realistic.
        $students = [
            ['Budi Santoso', 'budi@test.com', [
                'Hello PHP' => 'echo', 'PHP Variable Symbol' => '$', 'Array Length' => 'count',
                'SQL Read Data' => 'select', 'Hyperlink Tag' => 'a', 'Modulo' => '1',
                'Remove Duplicates' => 'DISTINCT', 'New Migration' => 'migration',
                'One To Many' => 'hasMany', 'Decode JSON' => 'json_decode',
            ]],
            ['Citra Lestari', 'citra@test.com', [
                'Hello PHP' => 'ECHO', 'PHP Variable Symbol' => '$', 'Array Length' => 'count',
                'SQL Read Data' => 'SELECT', 'Hyperlink Tag' => 'a', 'Modulo' => '1',
                'Remove Duplicates' => 'DISTINCT', 'New Migration' => 'migrate',
            ]],
            ['Dewi Anggraini', 'dewi@test.com', [
                'Hello PHP' => 'echo', 'PHP Variable Symbol' => '@', 'Array Length' => 'count',
                'SQL Read Data' => 'SELECT', 'Hyperlink Tag' => 'link', 'Modulo' => '3',
            ]],
            ['Eko Prasetyo', 'eko@test.com', [
                'Hello PHP' => 'print', 'PHP Variable Symbol' => '$',
                'Array Length' => 'length', 'SQL Read Data' => 'SELECT',
            ]],
            ['Fajar Nugroho', 'fajar@test.com', [
                'Hello PHP' => 'echo', 'PHP Variable Symbol' => '$',
            ]],
        ];

        foreach ($students as [$name, $email, $answers]) {
            // New users get role "student" and 0 points from the database defaults.
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password123']
            );

            $total = 0;

            foreach ($answers as $title => $answer) {
                $challenge = Challenge::where('title', $title)->first();

                // Same comparison rule as SubmissionController.
                $isCorrect = mb_strtolower(trim($answer)) === mb_strtolower(trim($challenge->correct_answer));

                Submission::updateOrCreate(
                    ['user_id' => $user->id, 'challenge_id' => $challenge->id],
                    ['answer' => $answer, 'is_correct' => $isCorrect]
                );

                if ($isCorrect) {
                    $total += $challenge->points;
                }
            }

            // "points" is not in $fillable (security), so we set it with forceFill.
            // The total is recalculated from the data, so it always matches.
            $user->forceFill(['points' => $total])->save();
        }
    }
}