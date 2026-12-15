<?php

namespace Tests\Feature;

use App\Models\Challenge;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DevQuestTest extends TestCase
{
    // Before each test, rebuild the (test) database so every test starts clean.
    use RefreshDatabase;

    /* =====================================================================
     |  Helpers: small functions that create test data
     ===================================================================== */

    private function makeChallenge(array $overrides = []): Challenge
    {
        return Challenge::create(array_merge([
            'title'          => 'Hello PHP',
            'description'    => 'Which keyword prints text to the screen?',
            'difficulty'     => 'Easy',
            'points'         => 10,
            'correct_answer' => 'echo',
        ], $overrides));
    }

    private function challengeData(array $overrides = []): array
    {
        return array_merge([
            'title'          => 'New Challenge',
            'description'    => 'Describe the task here.',
            'difficulty'     => 'Medium',
            'points'         => 20,
            'correct_answer' => 'secret',
        ], $overrides);
    }

    /* =====================================================================
     |  Authentication and roles
     ===================================================================== */

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('challenges.index'))
            ->assertRedirect(route('login'));
    }

    public function test_new_registrations_are_always_students(): void
    {
        // The attacker tries to sneak in a "role" field.
        $this->post('/register', [
            'name'                  => 'Mallory',
            'email'                 => 'mallory@test.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'admin',
        ]);

        $this->assertAuthenticated();

        $user = User::where('email', 'mallory@test.com')->first();

        $this->assertSame('student', $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_dashboard_shows_the_right_page_for_each_role(): void
    {
        $student = User::factory()->create(['name' => 'Sam Student']);
        $admin   = User::factory()->admin()->create();

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Welcome back, Sam Student');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Admin dashboard');
    }

    /* =====================================================================
     |  Challenge management (admin only)
     ===================================================================== */

    public function test_student_cannot_open_the_create_challenge_page(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('challenges.create'))
            ->assertForbidden();
    }

    public function test_student_cannot_create_a_challenge(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->post(route('challenges.store'), $this->challengeData())
            ->assertForbidden();

        $this->assertDatabaseCount('challenges', 0);
    }

    public function test_student_cannot_update_or_delete_a_challenge(): void
    {
        $student   = User::factory()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($student)
            ->put(route('challenges.update', $challenge), $this->challengeData())
            ->assertForbidden();

        $this->actingAs($student)
            ->delete(route('challenges.destroy', $challenge))
            ->assertForbidden();

        // Still there, still unchanged.
        $this->assertDatabaseHas('challenges', [
            'id'    => $challenge->id,
            'title' => 'Hello PHP',
        ]);
    }

    public function test_admin_can_create_a_challenge(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('challenges.store'), $this->challengeData())
            ->assertRedirect(route('challenges.index'));

        $this->assertDatabaseHas('challenges', [
            'title'  => 'New Challenge',
            'points' => 20,
        ]);
    }

    public function test_admin_can_update_a_challenge(): void
    {
        $admin     = User::factory()->admin()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($admin)
            ->put(route('challenges.update', $challenge), $this->challengeData(['title' => 'Renamed']))
            ->assertRedirect(route('challenges.show', $challenge));

        $this->assertDatabaseHas('challenges', [
            'id'    => $challenge->id,
            'title' => 'Renamed',
        ]);
    }

    public function test_admin_can_delete_a_challenge(): void
    {
        $admin     = User::factory()->admin()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($admin)
            ->delete(route('challenges.destroy', $challenge))
            ->assertRedirect(route('challenges.index'));

        $this->assertDatabaseMissing('challenges', ['id' => $challenge->id]);
    }

    public function test_challenge_form_requires_every_field(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('challenges.store'), [])
            ->assertSessionHasErrors([
                'title', 'description', 'difficulty', 'points', 'correct_answer',
            ]);

        $this->assertDatabaseCount('challenges', 0);
    }

    public function test_challenge_form_rejects_bad_values(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('challenges.store'), $this->challengeData([
                'difficulty' => 'Impossible',
                'points'     => 0,
            ]))
            ->assertSessionHasErrors(['difficulty', 'points']);
    }

    /* =====================================================================
     |  The correct answer must stay secret
     ===================================================================== */

    public function test_correct_answer_never_appears_for_students(): void
    {
        $student   = User::factory()->create();
        $challenge = $this->makeChallenge(['correct_answer' => 'zq-secret-777']);

        // On the list page...
        $this->actingAs($student)
            ->get(route('challenges.index'))
            ->assertOk()
            ->assertDontSee('zq-secret-777');

        // ...on the detail page...
        $this->actingAs($student)
            ->get(route('challenges.show', $challenge))
            ->assertOk()
            ->assertSee('Hello PHP')
            ->assertDontSee('zq-secret-777');

        // ...and still not after submitting a wrong answer.
        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), ['answer' => 'nope']);

        $this->actingAs($student)
            ->get(route('challenges.show', $challenge))
            ->assertDontSee('zq-secret-777');
    }

    public function test_admin_can_see_the_correct_answer(): void
    {
        $admin     = User::factory()->admin()->create();
        $challenge = $this->makeChallenge(['correct_answer' => 'zq-secret-777']);

        $this->actingAs($admin)
            ->get(route('challenges.show', $challenge))
            ->assertOk()
            ->assertSee('zq-secret-777');
    }

    /* =====================================================================
     |  Submitting answers and scoring
     ===================================================================== */

    public function test_correct_answer_awards_the_challenge_points(): void
    {
        $student   = User::factory()->create();
        $challenge = $this->makeChallenge(); // 10 points, answer "echo"

        // Capital letters and spaces around the answer are fine.
        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), ['answer' => '  ECHO  '])
            ->assertRedirect(route('challenges.show', $challenge));

        $this->assertDatabaseHas('submissions', [
            'user_id'      => $student->id,
            'challenge_id' => $challenge->id,
            'is_correct'   => true,
        ]);

        $this->assertSame(10, $student->fresh()->points);
    }

    public function test_wrong_answer_awards_no_points(): void
    {
        $student   = User::factory()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), ['answer' => 'print']);

        $this->assertDatabaseHas('submissions', [
            'user_id'      => $student->id,
            'challenge_id' => $challenge->id,
            'is_correct'   => false,
        ]);

        $this->assertSame(0, $student->fresh()->points);
    }

    public function test_student_cannot_submit_the_same_challenge_twice(): void
    {
        $student   = User::factory()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), ['answer' => 'echo']);

        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), ['answer' => 'echo'])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('submissions', 1);
        $this->assertSame(10, $student->fresh()->points); // not 20
    }

    public function test_admin_cannot_submit_answers(): void
    {
        $admin     = User::factory()->admin()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($admin)
            ->post(route('submissions.store', $challenge), ['answer' => 'echo'])
            ->assertForbidden();

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_blank_answer_is_rejected(): void
    {
        $student   = User::factory()->create();
        $challenge = $this->makeChallenge();

        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), ['answer' => ''])
            ->assertSessionHasErrors('answer');

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_forged_form_fields_are_ignored(): void
    {
        $student   = User::factory()->create();
        $other     = User::factory()->create();
        $challenge = $this->makeChallenge();

        // A wrong answer, plus fake fields trying to cheat.
        $this->actingAs($student)
            ->post(route('submissions.store', $challenge), [
                'answer'     => 'wrong',
                'points'     => 9999,
                'is_correct' => 1,
                'user_id'    => $other->id,
            ]);

        // Saved for the real logged-in student, and marked incorrect.
        $this->assertDatabaseHas('submissions', [
            'user_id'    => $student->id,
            'is_correct' => false,
        ]);
        $this->assertDatabaseMissing('submissions', ['user_id' => $other->id]);

        // Nobody received any points.
        $this->assertSame(0, $student->fresh()->points);
        $this->assertSame(0, $other->fresh()->points);
    }

    /* =====================================================================
     |  Leaderboard
     ===================================================================== */

    public function test_leaderboard_lists_students_by_points_highest_first(): void
    {
        $viewer = User::factory()->admin()->create(['name' => 'Viewer Admin']);

        // Created in a "wrong" order on purpose.
        User::factory()->create(['name' => 'Alice Low', 'points' => 10]);
        User::factory()->create(['name' => 'Bob Top',   'points' => 50]);
        User::factory()->create(['name' => 'Cara Mid',  'points' => 30]);

        $this->actingAs($viewer)
            ->get(route('leaderboard.index'))
            ->assertOk()
            ->assertSeeInOrder(['Bob Top', 'Cara Mid', 'Alice Low']);
    }

    public function test_leaderboard_does_not_show_email_addresses(): void
    {
        $viewer = User::factory()->admin()->create();
        User::factory()->create(['email' => 'private@secret.test', 'points' => 5]);

        $this->actingAs($viewer)
            ->get(route('leaderboard.index'))
            ->assertOk()
            ->assertDontSee('private@secret.test');
    }

    public function test_students_with_equal_points_share_a_rank(): void
    {
        $viewer = User::factory()->admin()->create();

        User::factory()->create(['name' => 'Ann Tie', 'points' => 30]);
        User::factory()->create(['name' => 'Ben Tie', 'points' => 30]);
        User::factory()->create(['name' => 'Cy Low',  'points' => 10]);

        // Expected ranks: 1, 1, 3  (like in sports)
        $this->actingAs($viewer)
            ->get(route('leaderboard.index'))
            ->assertViewHas('students', function ($students) {
                return $students->pluck('rank')->all() === [1, 1, 3];
            });
    }

    /* =====================================================================
     |  Submission history
     ===================================================================== */

    public function test_student_history_shows_only_their_own_submissions(): void
    {
        $alice = User::factory()->create();
        $bob   = User::factory()->create();

        $alpha = $this->makeChallenge(['title' => 'Alpha Quest']);
        $beta  = $this->makeChallenge(['title' => 'Beta Quest']);

        Submission::create([
            'user_id' => $alice->id, 'challenge_id' => $alpha->id,
            'answer'  => 'x',        'is_correct'   => false,
        ]);
        Submission::create([
            'user_id' => $bob->id,   'challenge_id' => $beta->id,
            'answer'  => 'y',        'is_correct'   => false,
        ]);

        $this->actingAs($alice)
            ->get(route('submissions.index'))
            ->assertOk()
            ->assertSee('Alpha Quest')
            ->assertDontSee('Beta Quest');
    }

    public function test_student_cannot_open_the_admin_submissions_page(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->get(route('admin.submissions.index'))
            ->assertForbidden();
    }

    public function test_admin_sees_every_students_submissions(): void
    {
        $admin = User::factory()->admin()->create();
        $anna  = User::factory()->create(['name' => 'Anna Student']);
        $ben   = User::factory()->create(['name' => 'Ben Student']);
        $quest = $this->makeChallenge();

        Submission::create([
            'user_id' => $anna->id, 'challenge_id' => $quest->id,
            'answer'  => 'a',       'is_correct'   => true,
        ]);
        Submission::create([
            'user_id' => $ben->id,  'challenge_id' => $quest->id,
            'answer'  => 'b',       'is_correct'   => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.submissions.index'))
            ->assertOk()
            ->assertSee('Anna Student')
            ->assertSee('Ben Student');
    }

    public function test_admin_visiting_my_submissions_is_redirected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('submissions.index'))
            ->assertRedirect(route('admin.submissions.index'));
    }
}