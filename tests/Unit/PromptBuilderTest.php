<?php

namespace Tests\Unit;

use Local\AiCompanion\Services\PromptBuilder;
use PHPUnit\Framework\TestCase;

class PromptBuilderTest extends TestCase
{
    public function test_prompt_uses_mentor_medium_guidance_for_beginner_and_junior_learners(): void
    {
        $prompt = (new PromptBuilder())->build([], 'I am junior developer, should I learn Laravel or Vue first?');

        $this->assertStringContainsString('mentor-medium by default', $prompt);
        $this->assertStringContainsString('For beginner or junior learners', $prompt);
        $this->assertStringContainsString('about 250-450 words', $prompt);
        $this->assertStringContainsString('direct recommendation, tradeoffs, what to avoid, and the first practical step', $prompt);
    }

    public function test_prompt_keeps_cost_control_from_removing_useful_information(): void
    {
        $prompt = (new PromptBuilder())->build([], 'Explain API to beginner.');

        $this->assertStringNotContainsString('smallest complete answer', $prompt);
        $this->assertStringNotContainsString('Save tokens', $prompt);
        $this->assertStringContainsString('Control token cost by trimming filler words', $prompt);
        $this->assertStringContainsString('Do not control token cost by removing useful explanation, examples, tradeoffs, warnings, or practice steps.', $prompt);
    }
}
