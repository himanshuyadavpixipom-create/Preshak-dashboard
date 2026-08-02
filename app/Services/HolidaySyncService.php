<?php

namespace App\Services;

use App\Models\Festival;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Exception;

class HolidaySyncService
{
    protected const SOURCE = 'google_indian_holidays';

    // Google's public "Holidays in India" calendar — no API key required.
    protected const FEED_URL = 'https://calendar.google.com/calendar/ical/en.indian%23holiday%40group.v.calendar.google.com/public/basic.ics';

    /**
     * Fetch Indian holidays/festivals for the given year from Google's public
     * holiday calendar feed and upsert them into the festivals table.
     *
     * @return int Number of festivals created or updated.
     */
    public function syncYear(int $year): int
    {
        $response = Http::timeout(20)->get(self::FEED_URL);

        if (! $response->successful() || empty($response->body())) {
            throw new Exception("Holiday calendar feed request failed with status {$response->status()}.");
        }

        $events = $this->parseIcs($response->body(), $year);

        foreach ($events as $event) {
            Festival::updateOrCreate(
                [
                    'source' => self::SOURCE,
                    'external_id' => $event['external_id'],
                ],
                [
                    'name' => $event['name'],
                    'festival_date' => $event['date'],
                    'category' => $event['category'],
                ]
            );
        }

        return count($events);
    }

    /**
     * Minimal ICS parser: unfolds continuation lines, then pulls DTSTART/SUMMARY/DESCRIPTION
     * out of each VEVENT block, filtered to the requested year.
     */
    protected function parseIcs(string $ics, int $year): array
    {
        // RFC5545 line folding: continuation lines start with a single space or tab.
        $unfolded = preg_replace("/\r?\n[ \t]/", '', $ics);
        $lines = preg_split("/\r?\n/", $unfolded);

        $events = [];
        $current = [];
        $inEvent = false;

        foreach ($lines as $line) {
            if ($line === 'BEGIN:VEVENT') {
                $inEvent = true;
                $current = [];
                continue;
            }

            if ($line === 'END:VEVENT') {
                $inEvent = false;

                if (! empty($current['date']) && ! empty($current['name']) && (int) substr($current['date'], 0, 4) === $year) {
                    $dateFormatted = substr($current['date'], 0, 4) . '-' . substr($current['date'], 4, 2) . '-' . substr($current['date'], 6, 2);
                    $events[] = [
                        'date' => $dateFormatted,
                        'name' => $current['name'],
                        'category' => $current['category'] ?? 'Festival',
                        'external_id' => $current['date'] . '_' . Str::slug($current['name']),
                    ];
                }
                continue;
            }

            if (! $inEvent) {
                continue;
            }

            if (preg_match('/^DTSTART(?:;VALUE=DATE)?:(\d{8})/', $line, $m)) {
                $current['date'] = $m[1];
            } elseif (preg_match('/^SUMMARY:(.+)$/', $line, $m)) {
                $current['name'] = $this->unescapeIcsText($m[1]);
            } elseif (preg_match('/^DESCRIPTION:(.+)$/', $line, $m)) {
                $desc = $this->unescapeIcsText($m[1]);
                $current['category'] = str_contains(strtolower($desc), 'observance') ? 'Observance' : 'Public Holiday';
            }
        }

        return $events;
    }

    protected function unescapeIcsText(string $text): string
    {
        return str_replace(['\\n', '\\,', '\\;', '\\\\'], ["\n", ',', ';', '\\'], $text);
    }
}
