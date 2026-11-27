<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function makeApplication(User $user, array $overrides = []): JobApplication
    {
        return JobApplication::create(array_merge([
            'user_id' => $user->id,
            'company' => 'Test Company',
            'position' => 'QA Intern',
            'status' => 'applied',
            'applied_date' => now()->toDateString(),
        ], $overrides));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/applications')->assertRedirect('/login');
    }

    public function test_user_can_add_an_application(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/applications', [
            'company' => 'WSO2',
            'position' => 'QA Intern',
            'status' => 'applied',
            'applied_date' => now()->toDateString(),
        ])->assertRedirect(route('applications.index'));

        $this->assertDatabaseHas('job_applications', [
            'company' => 'WSO2',
            'user_id' => $user->id,
        ]);
    }

    public function test_company_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/applications', [
            'position' => 'QA Intern',
            'status' => 'applied',
            'applied_date' => now()->toDateString(),
        ])->assertSessionHasErrors('company');
    }

    public function test_user_can_move_application_to_another_status(): void
    {
        $user = User::factory()->create();
        $application = $this->makeApplication($user);

        $this->actingAs($user)
            ->patch(route('applications.status', $application), ['status' => 'interview'])
            ->assertRedirect();

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'interview',
        ]);
    }

    public function test_user_cannot_edit_another_users_application(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $application = $this->makeApplication($owner);

        $this->actingAs($other)
            ->get(route('applications.edit', $application))
            ->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_application(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $application = $this->makeApplication($owner);

        $this->actingAs($other)
            ->delete(route('applications.destroy', $application))
            ->assertForbidden();

        $this->assertDatabaseHas('job_applications', ['id' => $application->id]);
    }

    public function test_search_only_shows_matching_applications(): void
    {
        $user = User::factory()->create();
        $this->makeApplication($user, ['company' => 'Alpha Tech']);
        $this->makeApplication($user, ['company' => 'Beta Labs']);

        $this->actingAs($user)
            ->get('/applications?q=Alpha')
            ->assertSee('Alpha Tech')
            ->assertDontSee('Beta Labs');
    }

    public function test_follow_up_date_is_saved(): void
    {
        $user = User::factory()->create();
        $date = now()->addDays(3)->toDateString();

        $this->actingAs($user)->post('/applications', [
            'company' => 'Follow Corp',
            'position' => 'BA Intern',
            'status' => 'applied',
            'applied_date' => now()->toDateString(),
            'follow_up_date' => $date,
        ])->assertRedirect(route('applications.index'));

        $this->assertDatabaseHas('job_applications', [
            'company' => 'Follow Corp',
            'follow_up_date' => $date . ' 00:00:00',
        ]);
    }

    public function test_follow_up_due_today_appears_on_dashboard(): void
    {
        $user = User::factory()->create();
        $this->makeApplication($user, [
            'company' => 'Due Today Ltd',
            'follow_up_date' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertSee('Due Today Ltd')
            ->assertSee('Due today');
    }

    public function test_overdue_follow_up_appears_on_dashboard(): void
    {
        $user = User::factory()->create();
        $this->makeApplication($user, [
            'company' => 'Late Company',
            'follow_up_date' => now()->subDays(2)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertSee('Late Company')
            ->assertSee('Overdue by 2 days');
    }

    public function test_follow_up_more_than_a_week_away_is_hidden(): void
    {
        $user = User::factory()->create();
        $this->makeApplication($user, [
            'company' => 'Far Away Ltd',
            'follow_up_date' => now()->addDays(20)->toDateString(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertDontSee('Far Away Ltd');
    }

    public function test_follow_up_is_hidden_for_offer_and_rejected(): void
    {
        $user = User::factory()->create();
        $this->makeApplication($user, [
            'company' => 'Offer Corp',
            'status' => 'offer',
            'follow_up_date' => now()->toDateString(),
        ]);
        $this->makeApplication($user, [
            'company' => 'Rejected Corp',
            'status' => 'rejected',
            'follow_up_date' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertDontSee('Offer Corp')
            ->assertDontSee('Rejected Corp');
    }
}