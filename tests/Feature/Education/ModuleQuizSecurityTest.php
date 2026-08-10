<?php

namespace Tests\Feature\Education;

use App\Livewire\Education\ModuleQuiz;
use App\Models\EducationModule;
use App\Models\LiteracyQuiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ModuleQuizSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_correct_option_is_not_exposed_in_public_questions_property_or_snapshot(): void
    {
        $user = User::factory()->create();
        $module = EducationModule::create([
            'title' => 'Security Test Module',
            'content' => 'Test Content',
            'order' => 1,
            'category' => 'basics',
        ]);

        LiteracyQuiz::create([
            'module_id' => $module->id,
            'questions' => [
                [
                    'id' => 1,
                    'text' => 'Berapa persen dana darurat?',
                    'correct_option' => 3,
                    'options' => [
                        ['value' => 1, 'label' => '1 bulan'],
                        ['value' => 2, 'label' => '3 bulan'],
                        ['value' => 3, 'label' => '6 bulan'],
                    ],
                ],
            ],
        ]);

        $testable = Livewire::actingAs($user)
            ->test(ModuleQuiz::class, ['module' => $module]);

        $questions = $testable->get('questions');

        $this->assertNotEmpty($questions);
        $this->assertArrayNotHasKey('correct_option', $questions[0], 'correct_option must be stripped from public questions property.');

        // Snapshot JSON output inspection
        $snapshot = json_encode($testable->snapshot);
        $this->assertStringNotContainsString('correct_option', $snapshot, 'correct_option must not appear anywhere in wire:snapshot payload.');
    }
}
