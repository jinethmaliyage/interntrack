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
}