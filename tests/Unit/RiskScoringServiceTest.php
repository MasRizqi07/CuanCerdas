<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\RiskScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiskScoringServiceTest extends TestCase
{
    use RefreshDatabase;

    private RiskScoringService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RiskScoringService;
    }

    /** Helper: build answers array with same score for all questions */
    private function uniformAnswers(int $scorePerQuestion): array
    {
        $answers = [];
        foreach (config('risk_scoring.questions') as $q) {
            $answers[$q['id']] = $scorePerQuestion;
        }

        return $answers;
    }

    public function test_score_sums_answers(): void
    {
        $answers = [1 => 2, 2 => 3, 3 => 1, 4 => 4, 5 => 2, 6 => 3];
        $this->assertEquals(15, $this->service->score($answers));
    }

    public function test_map_to_profile_konservatif_lower_bound(): void
    {
        // min skor = 6 (6 pertanyaan x 1)
        $this->assertEquals('konservatif', $this->service->mapToProfile(6));
    }

    public function test_map_to_profile_konservatif_upper_bound(): void
    {
        $this->assertEquals('konservatif', $this->service->mapToProfile(11));
    }

    public function test_map_to_profile_moderat_lower_bound(): void
    {
        $this->assertEquals('moderat', $this->service->mapToProfile(12));
    }

    public function test_map_to_profile_moderat_upper_bound(): void
    {
        $this->assertEquals('moderat', $this->service->mapToProfile(18));
    }

    public function test_map_to_profile_agresif_lower_bound(): void
    {
        $this->assertEquals('agresif', $this->service->mapToProfile(19));
    }

    public function test_map_to_profile_agresif_upper_bound(): void
    {
        // max skor = 24 (6 pertanyaan x 4)
        $this->assertEquals('agresif', $this->service->mapToProfile(24));
    }

    public function test_map_to_profile_out_of_range_below(): void
    {
        $this->expectException(\OutOfRangeException::class);
        $this->service->mapToProfile(5);
    }

    public function test_map_to_profile_out_of_range_above(): void
    {
        $this->expectException(\OutOfRangeException::class);
        $this->service->mapToProfile(25);
    }

    public function test_submit_quiz_creates_risk_profile(): void
    {
        $user = User::factory()->create();
        $answers = $this->uniformAnswers(3); // total 18 = moderat

        $profile = $this->service->submitQuiz($user, $answers);

        $this->assertEquals('moderat', $profile->profile_type);
        $this->assertEquals(18, $profile->score);
        $this->assertEquals($user->id, $profile->user_id);
        $this->assertDatabaseHas('risk_profiles', [
            'user_id' => $user->id,
            'profile_type' => 'moderat',
        ]);
    }

    public function test_submit_quiz_konservatif(): void
    {
        $user = User::factory()->create();
        $answers = $this->uniformAnswers(1); // total 6 = konservatif

        $profile = $this->service->submitQuiz($user, $answers);
        $this->assertEquals('konservatif', $profile->profile_type);
    }

    public function test_submit_quiz_agresif(): void
    {
        $user = User::factory()->create();
        $answers = $this->uniformAnswers(4); // total 24 = agresif

        $profile = $this->service->submitQuiz($user, $answers);
        $this->assertEquals('agresif', $profile->profile_type);
    }

    public function test_submit_quiz_incomplete_answers_throws(): void
    {
        $user = User::factory()->create();
        // Only answer 3 out of 6 questions
        $answers = [1 => 2, 2 => 3, 3 => 1];

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Belum semua pertanyaan dijawab.');
        $this->service->submitQuiz($user, $answers);
    }

    public function test_submit_quiz_empty_answers_throws(): void
    {
        $user = User::factory()->create();

        $this->expectException(\InvalidArgumentException::class);
        $this->service->submitQuiz($user, []);
    }

    public function test_submit_quiz_rejects_tampered_option_score(): void
    {
        $user = User::factory()->create();
        $answers = $this->uniformAnswers(2);
        $answers[1] = 99;

        $this->expectException(\InvalidArgumentException::class);
        $this->service->submitQuiz($user, $answers);
    }
}
