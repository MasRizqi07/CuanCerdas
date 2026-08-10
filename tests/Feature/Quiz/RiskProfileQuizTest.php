<?php

namespace Tests\Feature\Quiz;

use App\Livewire\Quiz\RiskProfileQuiz;
use App\Models\Badge;
use App\Models\RiskProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RiskProfileQuizTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Badge::create([
            'code' => 'first_quiz',
            'name' => 'First Quiz',
            'description' => 'Completed first quiz',
            'icon' => '🎯',
        ]);
    }

    public function test_submitting_complete_risk_profile_quiz_saves_profile_and_redirects_to_recommendation(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(RiskProfileQuiz::class)
            ->set('selectedAnswers', [
                1 => 3,
                2 => 3,
                3 => 3,
                4 => 3,
                5 => 3,
                6 => 3,
            ])
            ->call('submit')
            ->assertRedirect(route('recommendation'));

        $this->assertDatabaseHas('risk_profiles', [
            'user_id' => $user->id,
            'profile_type' => 'moderat',
        ]);

        $this->assertDatabaseHas('user_badges', [
            'user_id' => $user->id,
        ]);
    }

    public function test_incomplete_quiz_submission_flashes_error_and_does_not_save_profile(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(RiskProfileQuiz::class)
            ->call('selectAnswer', 1, 2)
            ->call('selectAnswer', 2, 2)
            ->call('submit')
            ->assertSee('Jawab semua pertanyaan dulu sebelum submit ya!');

        $this->assertDatabaseMissing('risk_profiles', [
            'user_id' => $user->id,
        ]);
    }
}
