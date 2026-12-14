<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function store(Request $request, Challenge $challenge): RedirectResponse
    {
        //logged-in user
        $user = $request->user();

        //admin manage challange
        abort_if($user->isAdmin(), 403, 'Admins cannot submit answers.');

        //Validate form input
        $validated = $request->validate([
            'answer' => 'required|string|max:255',
        ]);

        //Check if user already submitted before
        $alreadySubmitted = $user->submissions()
        ->where('challenge_id', $challenge->id)
        ->exists();

        if ($alreadySubmitted) {
            return redirect()
            ->route('challenges.show', $challenge)
            ->with('error', 'You have already submitted an answer for this challenge.');
        }

        //decide if the answer is correct
        $isCorrect = $this->answersMatch($validated['answer'], $challenge->correct_answer);

        //save submission
        try {
            $user->submissions()->create([
                'challenge_id' => $challenge->id,
                'answer' => $validated['answer'],
                'is_correct' => $isCorrect,
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return redirect()
            ->route('challenges.show', $challenge)
            ->with('error', 'You have already submitted an answer for this challenge.');
        }

        //redirect with success message
        if ($isCorrect) {
            return redirect()
            ->route('challenges.show', $challenge)
            ->with('success', 'Well done! Your answer is correct.');
        } else {
            return redirect()
            ->route('challenges.show', $challenge)
            ->with('error', 'Better luck next time buddy.');
        }
    }

    private function answersMatch(string $submitted, string $correct): bool
    {
        return mb_strtolower(trim($submitted)) === mb_strtolower(trim($correct));
    }
}
