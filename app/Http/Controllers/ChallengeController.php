<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ChallengeController extends Controller
{
    /**
     * Show the list of all challenges.
     */
    public function index(): View
    {
        $challenges = Challenge::latest()->paginate(10);

        return view('challenges.index', compact('challenges'));
    }

    /**
     * Show the "create challenge" form.
     */
    public function create(): View
    {
        // An empty Challenge lets the shared form show blank fields.
        return view('challenges.create', ['challenge' => new Challenge()]);
    }

    /**
     * Save a new challenge.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateChallenge($request);

        Challenge::create($validated);

        return redirect()
            ->route('challenges.index')
            ->with('success', 'Challenge created successfully.');
    }

    /**
     * Show one challenge.
     */
    public function show(Request $request, Challenge $challenge): View
    {
        $submission = $request->user()
            ->submissions()
            ->where('challenge_id', $challenge->id)
            ->first();

        return view('challenges.show', compact('challenge', 'submission'));
    }

    /**
     * Show the "edit challenge" form.
     */
    public function edit(Challenge $challenge): View
    {
        return view('challenges.edit', compact('challenge'));
    }

    /**
     * Save the changes to an existing challenge.
     */
    public function update(Request $request, Challenge $challenge): RedirectResponse
    {
        $validated = $this->validateChallenge($request);

        $challenge->update($validated);

        return redirect()
            ->route('challenges.show', $challenge)
            ->with('success', 'Challenge updated successfully.');
    }

    /**
     * Delete a challenge.
     */
    public function destroy(Challenge $challenge): RedirectResponse
    {
        $challenge->delete();

        return redirect()
            ->route('challenges.index')
            ->with('success', 'Challenge deleted.');
    }

    /**
     * The validation rules, shared by store() and update().
     */
    private function validateChallenge(Request $request): array
    {
        return $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'difficulty'     => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'points'         => ['required', 'integer', 'min:1', 'max:1000'],
            'correct_answer' => ['required', 'string', 'max:255'],
        ]);
    }
}