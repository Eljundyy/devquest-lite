<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Submission;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    /**
     * A student's own submission history.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Admins don't answer challenges, so send them to the full list.
        if ($user->isAdmin()) {
            return redirect()->route('admin.submissions.index');
        }

        $submissions = $user->submissions()
            ->with('challenge')
            ->latest()
            ->paginate(10);

        return view('submissions.index', compact('submissions'));
    }

    /**
     * Admin only: every submission from every student.
     */
    public function adminIndex(): View
    {
        $submissions = Submission::with(['user', 'challenge'])
            ->latest()
            ->paginate(15);

        return view('admin.submissions', compact('submissions'));
    }

    /**
     * Receive a student's answer to a challenge.
     */
    public function store(Request $request, Challenge $challenge): RedirectResponse
    {
        // The logged-in user, decided by the server (never by the form).
        $user = $request->user();

        // 1. Admins manage challenges. They do not compete.
        abort_if($user->isAdmin(), 403, 'Admins cannot submit answers.');

        // 2. Validate the form input.
        $validated = $request->validate([
            'answer' => ['required', 'string', 'max:255'],
        ]);

        // 3. Has this student already answered this challenge?
        $alreadySubmitted = $user->submissions()
            ->where('challenge_id', $challenge->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()
                ->route('challenges.show', $challenge)
                ->with('error', 'You have already submitted an answer for this challenge.');
        }

        // 4. The server decides if the answer is correct.
        $isCorrect = $this->answersMatch($validated['answer'], $challenge->correct_answer);

        // 5. Save the submission AND award the points, as one all-or-nothing unit.
        try {
            DB::transaction(function () use ($user, $challenge, $validated, $isCorrect) {

                $user->submissions()->create([
                    'challenge_id' => $challenge->id,
                    'answer'       => $validated['answer'],
                    'is_correct'   => $isCorrect,
                ]);

                if ($isCorrect) {
                    // Points come from the database, never from the form.
                    $user->increment('points', $challenge->points);
                }
            });
        } catch (UniqueConstraintViolationException $e) {
            // Two requests arrived at the same moment (for example a
            // double-click). The database's unique rule stopped the second one,
            // and the transaction rolled back, so no points were added.
            return redirect()
                ->route('challenges.show', $challenge)
                ->with('error', 'You have already submitted an answer for this challenge.');
        }

        // 6. Tell the student the result.
        if ($isCorrect) {
            return redirect()
                ->route('challenges.show', $challenge)
                ->with('success', "Correct answer! You earned {$challenge->points} points.");
        }

        return redirect()
            ->route('challenges.show', $challenge)
            ->with('error', 'Incorrect answer. Better luck on the next challenge!');
    }

    /**
     * Compare two answers, ignoring capital letters and extra spaces.
     * So "ECHO " and "echo" count as the same answer.
     */
    private function answersMatch(string $submitted, string $correct): bool
    {
        return mb_strtolower(trim($submitted)) === mb_strtolower(trim($correct));
    }
}