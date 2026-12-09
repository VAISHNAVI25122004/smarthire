<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class OcrService
{
    /** True when the text layer is too short to be a real resume (a scanned file). */
    public function needsOcr(string $text): bool
    {
        return mb_strlen(trim($text)) < config('ocr.min_text_chars');
    }

    public function recognise(string $absolutePath): string
    {
        $dir = storage_path('app/private/ocr-tmp/'.Str::uuid());
        File::makeDirectory($dir, 0700, true);

        try {
            $text = [];

            foreach ($this->toImages($absolutePath, $dir) as $image) {
                $text[] = $this->runTesseract($image);
            }

            return trim(implode("\n", $text));
        } finally {
            File::deleteDirectory($dir);
        }
    }

    /** @return array<int, string> Image paths to read, in page order. */
    private function toImages(string $path, string $dir): array
    {
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'pdf') {
            return [$path];
        }

        $process = new Process([
            config('ocr.pdftoppm'),
            '-png', '-r', '200',
            '-f', '1', '-l', (string) config('ocr.max_pages'),
            $path,
            $dir.'/page',
        ]);
        $process->setTimeout(config('ocr.timeout'));
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('PDF to image conversion failed.');
        }

        $images = glob($dir.'/page*.png') ?: [];
        sort($images);

        return $images;
    }

    private function runTesseract(string $image): string
    {
        $process = new Process([
            config('ocr.tesseract'),
            $image,
            'stdout',
            '-l', config('ocr.languages'),
        ]);
        $process->setTimeout(config('ocr.timeout'));
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Text recognition failed.');
        }

        return $process->getOutput();
    }
}