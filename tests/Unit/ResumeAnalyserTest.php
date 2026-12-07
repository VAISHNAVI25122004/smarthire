<?php

namespace Tests\Unit;

use App\Services\ResumeAnalyser;
use Tests\TestCase;

class ResumeAnalyserTest extends TestCase
{
    public function test_it_finds_skills_with_evidence(): void
    {
        $result = app(ResumeAnalyser::class)->analyse(
            'I use PHP and Laravel every day. I design databases in MySQL.'
        );

        $skills = array_column($result['skills'], 'skill');

        $this->assertContains('PHP', $skills);
        $this->assertContains('Laravel', $skills);
        $this->assertContains('MySQL', $skills);
        $this->assertSame('rules-v1', $result['model']);
    }

    public function test_java_does_not_match_javascript(): void
    {
        $result = app(ResumeAnalyser::class)->analyse('I build apps in JavaScript.');

        $skills = array_column($result['skills'], 'skill');

        $this->assertContains('JavaScript', $skills);
        $this->assertNotContains('Java', $skills);
    }

    public function test_it_returns_no_skills_when_none_are_mentioned(): void
    {
        $result = app(ResumeAnalyser::class)->analyse('I enjoy cooking and hiking.');

        $this->assertSame([], $result['skills']);
    }

    public function test_it_keeps_at_most_three_evidence_sentences(): void
    {
        $text = 'PHP one. PHP two. PHP three. PHP four.';

        $result = app(ResumeAnalyser::class)->analyse($text);

        $php = collect($result['skills'])->firstWhere('skill', 'PHP');

        $this->assertCount(3, $php['evidence']);
    }
}
