<?php

namespace Tests\Feature;

use App\Livewire\Education\ModuleDetail;
use App\Livewire\Education\ModuleQuiz;
use App\Livewire\Portfolio\StartSimulation;
use App\Livewire\Quiz\RiskProfileQuiz;
use App\Models\EducationModule;
use App\Models\User;
use Database\Seeders\AllocationPresetSeeder;
use Database\Seeders\AssetCategorySeeder;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\EducationModuleSeeder;
use Database\Seeders\HistoricalNavSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Tests\TestCase;

class EndToEndUserJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_mvp_user_journey_from_registration_to_badges_without_error(): void
    {
        $this->seed([
            AssetCategorySeeder::class,
            AllocationPresetSeeder::class,
            BadgeSeeder::class,
            EducationModuleSeeder::class,
            HistoricalNavSeeder::class,
        ]);

        // 1. Register new user
        Volt::test('pages.auth.register')
            ->set('name', 'Rizqi Tester')
            ->set('email', 'rizqi@example.com')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'rizqi@example.com')->firstOrFail();

        // 2. Accessing /dashboard without RiskProfile redirects to risk quiz
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('quiz.risk-profile'));

        // 3. Complete risk profile quiz
        Livewire::actingAs($user)
            ->test(RiskProfileQuiz::class)
            ->set('selectedAnswers', [1 => 3, 2 => 3, 3 => 3, 4 => 3, 5 => 3, 6 => 3])
            ->call('submit')
            ->assertRedirect(route('recommendation'));

        // 4. View recommendation page
        $this->actingAs($user)
            ->get(route('recommendation'))
            ->assertOk()
            ->assertSee('Robo-Advisor: Profil Moderat')
            ->assertSee('Pasar Uang')
            ->assertSee('Obligasi')
            ->assertSee('Saham & Campuran');

        // 5. Start simulation
        Livewire::actingAs($user)
            ->test(StartSimulation::class)
            ->set('initialBalance', 10000000)
            ->call('start')
            ->assertRedirect(route('simulation.dashboard'));

        // 6. Render portfolio dashboard with Chart.js script
        $this->actingAs($user)
            ->get(route('simulation.dashboard'))
            ->assertOk()
            ->assertSee('Rp 10.000.000')
            ->assertSeeHtml('new window.Chart(');

        // 7. Visit education list, detail, and pass quiz
        $module = EducationModule::orderBy('order')->firstOrFail();
        $this->actingAs($user)->get(route('learn'))->assertOk()->assertSee($module->title);

        Livewire::actingAs($user)
            ->test(ModuleDetail::class, ['module' => $module])
            ->assertOk();

        $answers = [];
        foreach ($module->quiz->questions as $q) {
            $answers[$q['id']] = $q['correct_option'];
        }

        Livewire::actingAs($user)
            ->test(ModuleQuiz::class, ['module' => $module])
            ->set('answers', $answers)
            ->call('submit')
            ->assertSet('passed', true)
            ->assertSet('score', 100);

        // 8. Verify profile page and dashboard
        $this->actingAs($user)->get(route('profile'))->assertOk()->assertSee('Ulangi Kuis');
        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('Rizqi');

        // 9. Verify earned badges and streak
        $user->refresh();
        $this->assertEquals(3, $user->badges()->count());
        $this->assertEquals(1, $user->streak->current_streak);
    }
}
