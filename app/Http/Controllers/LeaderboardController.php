<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    /**
     * Show the ranking of all students.
     */
    public function index(Request $request): View
    {
        // Only names and points are loaded: no emails, no passwords.
        $students = User::where('role', 'student')
            ->orderByDesc('points')
            ->orderBy('name')
            ->take(50)
            ->get(['id', 'name', 'points']);

        // Give each student a rank. Students with equal points share a rank.
        $rank = 0;
        $previousPoints = null;

        foreach ($students as $position => $student) {
            if ($student->points !== $previousPoints) {
                $rank = $position + 1;
                $previousPoints = $student->points;
            }

            $student->rank = $rank;
        }

        // The logged-in student's own rank (admins don't have one).
        $myRank = null;
        $user = $request->user();

        if (! $user->isAdmin()) {
            $myRank = User::where('role', 'student')
                ->where('points', '>', $user->points)
                ->count() + 1;
        }

        return view('leaderboard.index', compact('students', 'myRank'));
    }
}