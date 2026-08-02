<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ReminderService;
use App\Services\AdminDigestService;
use App\Models\Reminder;
use App\Models\PaymentRecord;
use Illuminate\Support\Carbon;

class ScanRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crm:scan-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan clients for upcoming events, prepare reminders, and send the admin daily digest';

    /**
     * Execute the console command.
     */
    public function handle(ReminderService $reminderService, AdminDigestService $digestService)
    {
        $this->info('Starting Reminder Scan for ' . Carbon::today()->format('Y-m-d') . '...');

        $today = Carbon::today();

        $birthdayCount = $this->scanBirthdays($reminderService, $today);
        $anniversaryCount = $this->scanAnniversaries($reminderService, $today);
        $premiumCount = $this->scanPremiumDueEscalations($reminderService, $today);
        $festivalCount = \App\Models\Festival::whereDate('festival_date', $today)->count();

        $this->info('-----------------------------------');
        $this->info('Scan complete! Pending records have been safely generated in the reminders table without duplicates.');

        // Midnight admin digest — summarizes today's events. Client messages are dispatched separately at 09:30 AM.
        $digestService->sendDailyDigest([
            'birthdays' => $birthdayCount,
            'anniversaries' => $anniversaryCount,
            'premium_dues' => $premiumCount,
            'festivals' => $festivalCount,
        ], $today);
    }

    protected function scanBirthdays(ReminderService $reminderService, Carbon $today): int
    {
        $birthdays = $reminderService->getUpcomingBirthdays($today, $today);

        $this->info("Birthdays Today: " . $birthdays->count());
        foreach ($birthdays as $client) {
            $this->line(" - {$client->name} ({$client->phone})");
            Reminder::firstOrCreate(
                [
                    'client_id' => $client->id,
                    'type' => 'birthday',
                    'event_date' => Carbon::parse($client->birthday)->setYear($today->year),
                    'reminder_date' => $today,
                ],
                [
                    'title' => "{$client->name}'s Birthday",
                    'status' => Reminder::STATUS_PENDING,
                    'source' => 'system'
                ]
            );
        }

        return $birthdays->count();
    }

    protected function scanAnniversaries(ReminderService $reminderService, Carbon $today): int
    {
        $anniversaries = $reminderService->getUpcomingAnniversaries($today, $today);

        $this->info("Anniversaries Today: " . $anniversaries->count());
        foreach ($anniversaries as $client) {
            $this->line(" - {$client->name} ({$client->phone})");
            Reminder::firstOrCreate(
                [
                    'client_id' => $client->id,
                    'type' => 'anniversary',
                    'event_date' => Carbon::parse($client->anniversary_date)->setYear($today->year),
                    'reminder_date' => $today,
                ],
                [
                    'title' => "{$client->name}'s Anniversary",
                    'status' => Reminder::STATUS_PENDING,
                    'source' => 'system'
                ]
            );
        }

        return $anniversaries->count();
    }

    /**
     * Multi-step premium-due escalation:
     *   T-7 (soft, SMS) -> T-3 (mid, WhatsApp) -> T-0 (final, configurable channel).
     * A step is only created on the day it becomes due, and the whole cycle is
     * skipped once the client's payment for that due date is marked 'paid'.
     */
    protected function scanPremiumDueEscalations(ReminderService $reminderService, Carbon $today): int
    {
        // Look far enough ahead to catch clients whose due date is exactly 7 days out.
        $dueSoon = $reminderService->getUpcomingPremiumDues($today, $today->copy()->addDays(7));

        $created = 0;
        $this->info("Premium Due Clients In Window: " . $dueSoon->count());

        foreach ($dueSoon as $client) {
            // Resolve the actual upcoming due date (this year, or next year if it already passed).
            $eventDate = Carbon::parse($client->premium_due_date)->setYear($today->year);
            if ($eventDate->isBefore($today)) {
                $eventDate->addYear();
            }

            $daysUntilDue = $today->diffInDays($eventDate, false);

            $step = match ((int) $daysUntilDue) {
                7 => Reminder::ESCALATION_SOFT,
                3 => Reminder::ESCALATION_MID,
                0 => Reminder::ESCALATION_FINAL,
                default => null,
            };

            if ($step === null) {
                continue; // Not a trigger day for this client's cycle.
            }

            // Halt the whole cycle if this due date has already been marked paid.
            $paymentRecord = PaymentRecord::firstOrCreate(
                ['client_id' => $client->id, 'due_date' => $eventDate->format('Y-m-d')],
                ['status' => PaymentRecord::STATUS_PENDING]
            );

            if ($paymentRecord->isPaid()) {
                $this->line(" - {$client->name}: payment already marked paid, skipping {$step} reminder.");
                continue;
            }

            $this->line(" - {$client->name} ({$eventDate->format('M j')}) — {$step} step");

            Reminder::firstOrCreate(
                [
                    'client_id' => $client->id,
                    'type' => 'premium_due',
                    'event_date' => $eventDate,
                    'reminder_date' => $today,
                ],
                [
                    'escalation_step' => $step,
                    'title' => "{$client->name}'s Premium Due ({$step})",
                    'status' => Reminder::STATUS_PENDING,
                    'source' => 'system'
                ]
            );

            $created++;
        }

        $this->info("Premium Due Escalation Reminders Created: {$created}");

        return $created;
    }
}
