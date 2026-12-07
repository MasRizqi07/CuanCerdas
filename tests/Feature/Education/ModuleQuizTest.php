<?php

namespace Tests\Feature\Education;

use App\Livewire\Education\ModuleQuiz;
use App\Models\Badge;
use App\Models\EducationModule;
use App\Models\LiteracyQuiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ModuleQuizTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Badge::create([
            'code' => 'first_module',
            'name' => 'First Module',
            'description' => 'Completed a module',
            'icon' => '📚',
        ]);
    }

    public function test_submitting_quiz_with_score_above_70_passes_awards_badge_and_saves_progress(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create([
            'title' => 'Reksadana Basics',
            'content' => 'Test Content',
            'order' => 1,
            'category' => 'basics',
        ]);

        LiteracyQuiz::create([
            'module_id' => $module->id,
            'questions' => [
                ['id' => 1, 'text' => 'Q1', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
                ['id' => 2, 'text' => 'Q2', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
            ],
        ]);

        $testable = Livewire::actingAs($user)
            ->test(ModuleQuiz::class, ['module' => $module])
            ->call('selectAnswer', 1, 1)
            ->call('selectAnswer', 2, 1)
            ->call('submit');

        $this->assertTrue($testable->get('passed'));
        $this->assertEquals(100, $testable->get('score'));

        $this->assertDatabaseHas('user_module_progress', [
            'user_id' => $user->id,
            'module_id' => $module->id,
        ]);

        $this->assertDatabaseHas('user_badges', [
            'user_id' => $user->id,
        ]);
    }

    public function test_submitting_quiz_with_score_below_70_fails_without_badge_or_progress(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create([
            'title' => 'Reksadana Basics',
            'content' => 'Test Content',
            'order' => 1,
            'category' => 'basics',
        ]);

        LiteracyQuiz::create([
            'module_id' => $module->id,
            'questions' => [
                ['id' => 1, 'text' => 'Q1', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
                ['id' => 2, 'text' => 'Q2', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
            ],
        ]);

        $testable = Livewire::actingAs($user)
            ->test(ModuleQuiz::class, ['module' => $module])
            ->call('selectAnswer', 1, 2)
            ->call('selectAnswer', 2, 2)
            ->call('submit');

        $this->assertFalse($testable->get('passed'));
        $this->assertEquals(0, $testable->get('score'));

        $this->assertDatabaseMissing('user_module_progress', [
            'user_id' => $user->id,
            'module_id' => $module->id,
        ]);

        $this->assertDatabaseMissing('user_badges', [
            'user_id' => $user->id,
        ]);
    }

    public function test_retake_resets_score_passed_and_answers(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create([
            'title' => 'Reksadana Basics',
            'content' => 'Test Content',
            'order' => 1,
            'category' => 'basics',
        ]);

        LiteracyQuiz::create([
            'module_id' => $module->id,
            'questions' => [
                ['id' => 1, 'text' => 'Q1', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
            ],
        ]);

        $testable = Livewire::actingAs($user)
            ->test(ModuleQuiz::class, ['module' => $module])
            ->call('selectAnswer', 1, 1)
            ->call('submit')
            ->assertSet('score', 100)
            ->assertSet('passed', true)
            ->call('retake');

        $this->assertNull($testable->get('score'));
        $this->assertFalse($testable->get('passed'));
        $this->assertEmpty($testable->get('answers'));
    }
}
