<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the right dashboard for the logged-in user.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Admins get their own dashboard.
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->studentDashboard($user);
    }

    /**
     * The student dashboard.
     */
    private function studentDashboard(User $user): View
    {
        $totalChallenges = Challenge::count();

        // How many challenges this student has answered.
        $completed = $user->submissions()->count();

        // How many of those answers were correct.
        $correct = $user->submissions()->where('is_correct', true)->count();

        // Progress bar percentage (avoid dividing by zero).
        $percent = $totalChallenges > 0
            ? round(($completed / $totalChallenges) * 100)
            : 0;

        // Up to 5 challenges this student has NOT answered yet.
        $nextChallenges = Challenge::whereDoesntHave('submissions', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.student', [
            'user'            => $user,
            'totalChallenges' => $totalChallenges,
            'completed'       => $completed,
            'correct'         => $correct,
            'percent'         => $percent,
            'nextChallenges'  => $nextChallenges,
        ]);
    }

    /**
     * The admin dashboard.
     */
    private function adminDashboard(): View
    {
        $totalSubmissions   = Submission::count();
        $correctSubmissions = Submission::where('is_correct', true)->count();

        $correctRate = $totalSubmissions > 0
            ? round(($correctSubmissions / $totalSubmissions) * 100)
            : 0;

        return view('admin.dashboard', [
            'totalChallenges'  => Challenge::count(),
            'totalStudents'    => User::where('role', 'student')->count(),
            'totalSubmissions' => $totalSubmissions,
            'correctRate'      => $correctRate,
        ]);
    }
}