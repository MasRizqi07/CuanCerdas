<?php

namespace Tests\Unit;

use App\Models\Badge;
use App\Models\EducationModule;
use App\Models\LiteracyQuiz;
use App\Models\User;
use App\Services\LiteracyQuizService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiteracyQuizServiceTest extends TestCase
{
    use RefreshDatabase;

    private LiteracyQuizService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(LiteracyQuizService::class);
        Badge::create(['code' => 'first_module', 'name' => 'First Module', 'description' => 'Completed a module', 'icon' => '📚']);
    }

    public function test_submit_quiz_pass(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create(['title' => 'Test', 'content' => 'Test', 'order' => 1, 'category' => 'basics']);

        $questions = [
            ['id' => 1, 'text' => 'Q1', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
            ['id' => 2, 'text' => 'Q2', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
        ];
        $quiz = LiteracyQuiz::create(['module_id' => $module->id, 'questions' => $questions]);
        $answers = [1 => 1, 2 => 1];

        $result = $this->service->submitQuiz($user, $module, $questions, $answers);

        $this->assertTrue($result['passed']);
        $this->assertEquals(100, $result['score']);
        $this->assertDatabaseHas('user_module_progress', [
            'user_id' => $user->id,
            'module_id' => $module->id,
        ]);
        $this->assertDatabaseHas('user_badges', [
            'user_id' => $user->id,
        ]);
    }

    public function test_submit_quiz_fail(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create(['title' => 'Test', 'content' => 'Test', 'order' => 1, 'category' => 'basics']);

        $questions = [
            ['id' => 1, 'text' => 'Q1', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
            ['id' => 2, 'text' => 'Q2', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
        ];
        $quiz = LiteracyQuiz::create(['module_id' => $module->id, 'questions' => $questions]);
        $answers = [1 => 2, 2 => 2];

        $result = $this->service->submitQuiz($user, $module, $questions, $answers);

        $this->assertFalse($result['passed']);
        $this->assertEquals(0, $result['score']);
        $this->assertDatabaseMissing('user_module_progress', [
            'user_id' => $user->id,
            'module_id' => $module->id,
        ]);
    }

    public function test_submit_quiz_throws_exception_when_quiz_data_missing(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create(['title' => 'No Quiz Module', 'content' => 'Test', 'order' => 1, 'category' => 'basics']);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Data kuis tidak ditemukan atau rusak untuk module ini.');

        $this->service->submitQuiz($user, $module, [], []);
    }

    public function test_submit_quiz_rejects_invalid_option_value(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create(['title' => 'Test', 'content' => 'Test', 'order' => 1, 'category' => 'basics']);
        $questions = [
            ['id' => 1, 'text' => 'Q1', 'correct_option' => 1, 'options' => [['value' => 1, 'label' => 'A'], ['value' => 2, 'label' => 'B']]],
        ];
        LiteracyQuiz::create(['module_id' => $module->id, 'questions' => $questions]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Pilihan jawaban tidak valid.');

        $this->service->submitQuiz($user, $module, $questions, [1 => 99]);
    }
}
