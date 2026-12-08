<?php

namespace App\Services;

class TimelineAnalyser
{
    /** Gaps longer than this many months are flagged. */
    private const GAP_MONTHS = 6;

    private const MONTHS = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

    /**
     * Date ranges found in the resume text, the gaps between them and any overlaps.
     */
    public function analyse(?string $text): array
    {
        $periods = $this->periods($text ?? '');
        $gaps = [];
        $overlaps = [];

        for ($i = 1, $n = count($periods); $i < $n; $i++) {
            $previous = $periods[$i - 1];
            $next = $periods[$i];
            $between = $this->monthsBetween($previous['to'], $next['from']);

            if ($between > self::GAP_MONTHS) {
                $gaps[] = ['from' => $previous['to'], 'to' => $next['from'], 'months' => $between];
            } elseif ($between < 0) {
                $overlaps[] = ['from' => $next['from'], 'to' => $previous['to']];
            }
        }

        return ['periods' => $periods, 'gaps' => $gaps, 'overlaps' => $overlaps];
    }

    private function periods(string $text): array
    {
        $pattern = '/((?:jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)[a-z]*\.?\s+)?((?:19|20)\d{2})\s*(?:-|–|—|to)\s*((?:(?:jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)[a-z]*\.?\s+)?(?:19|20)\d{2}|present|current|now)/iu';

        preg_match_all($pattern, $text, $matches, PREG_SET_ORDER);

        $periods = [];

        foreach ($matches as $match) {
            $fromMonth = $this->monthNumber($match[1] ?? '') ?? 1;
            $from = sprintf('%04d-%02d', (int) $match[2], $fromMonth);

            $end = $match[3];

            if (preg_match('/present|current|now/i', $end)) {
                $to = now()->format('Y-m');
            } else {
                preg_match('/(?:19|20)\d{2}/', $end, $year);
                $to = sprintf('%04d-%02d', (int) $year[0], $this->monthNumber($end) ?? 12);
            }

            if ($from <= $to) {
                $periods[] = ['from' => $from, 'to' => $to, 'text' => trim($match[0])];
            }
        }

        usort($periods, fn (array $a, array $b) => strcmp($a['from'], $b['from']));

        return $periods;
    }

    private function monthNumber(string $text): ?int
    {
        if (preg_match('/\b(jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i', $text, $match)) {
            return array_search(strtolower($match[1]), self::MONTHS, true) + 1;
        }

        return null;
    }

    /** Whole months from one "YYYY-MM" to another. Negative when the second is earlier. */
    private function monthsBetween(string $from, string $to): int
    {
        [$fromYear, $fromMonth] = array_map('intval', explode('-', $from));
        [$toYear, $toMonth] = array_map('intval', explode('-', $to));

        return ($toYear * 12 + $toMonth) - ($fromYear * 12 + $fromMonth);
    }
}