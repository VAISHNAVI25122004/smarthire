<?php

return [
    'tesseract' => env('TESSERACT_PATH', 'tesseract'),
    'pdftoppm' => env('PDFTOPPM_PATH', 'pdftoppm'),
    'languages' => env('OCR_LANGUAGES', 'eng'),
    'max_pages' => 5,
    'timeout' => 90,
    'min_text_chars' => 80,
];