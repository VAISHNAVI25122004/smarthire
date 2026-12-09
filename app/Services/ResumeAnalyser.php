<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;

class ResumeAnalyser
{
    public function __construct(private OcrService $ocr) {}

    public function extractText(string $absolutePath): string
    {
        $text = '';

        if (strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION)) === 'pdf') {
            $text = (new Parser)->parseFile($absolutePath)->getText();
        }

        $text = trim(preg_replace('/[ \t]+/', ' ', $text) ?? '');

        if ($this->ocr->needsOcr($text)) {
            try {
                $text = $this->ocr->recognise($absolutePath);
            } catch (\Throwable $e) {
                // Keep whatever text was found. The resume is still analysed, just with less text.
                Log::warning('Resume OCR failed: '.$e->getMessage(), ['path' => $absolutePath]);
            }
        }

        return trim(preg_replace('/[ \t]+/', ' ', $text) ?? '');
    }

    public function analyse(string $text): array
    {
        $sentences = $this->sentences($text);
        $skills = [];

        foreach (config('skills') as $skill => $aliases) {
            $evidence = [];

            foreach ($sentences as $sentence) {
                if ($this->mentions($sentence, $aliases)) {
                    $evidence[] = mb_substr($sentence, 0, 240);
                }
            }

            if ($evidence !== []) {
                $skills[] = [
                    'skill' => $skill,
                    'evidence' => array_slice($evidence, 0, 3),
                ];
            }
        }

        return [
            'skills' => $skills,
            'model' => 'rules-v1',
        ];
    }

    private function mentions(string $sentence, array $aliases): bool
    {
        foreach ($aliases as $alias) {
            $pattern = '/(?<![a-z0-9])'.preg_quote($alias, '/').'(?![a-z0-9])/i';

            if (preg_match($pattern, $sentence) === 1) {
                return true;
            }
        }

        return false;
    }

    private function sentences(string $text): array
    {
        $parts = preg_split('/(?<=[.!?])\s+|\R+/', $text) ?: [];

        return array_values(array_filter(
            array_map('trim', $parts),
            fn (string $sentence) => strlen($sentence) >= 3,
        ));
    }
}