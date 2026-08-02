<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PaymentRecord;
use App\Models\Reminder;
use Illuminate\Support\Carbon;

class PaymentRecordController extends Controller
{
    /**
     * Mark the client's current premium-due cycle as paid.
     * This halts any further escalation reminders (soft/mid/final) for that cycle.
     */
    public function markPaid(Client $client)
    {
        if (! $client->premium_due_date) {
            return redirect()->back()->with('error', 'This client has no premium due date set.');
        }

        $eventDate = Carbon::parse($client->premium_due_date)->setYear(Carbon::today()->year);
        if ($eventDate->isBefore(Carbon::today())) {
            $eventDate->addYear();
        }

        PaymentRecord::updateOrCreate(
            ['client_id' => $client->id, 'due_date' => $eventDate->format('Y-m-d')],
            ['status' => PaymentRecord::STATUS_PAID, 'paid_at' => now()]
        );

        // Cancel any not-yet-sent escalation reminders queued for this cycle.
        Reminder::where('client_id', $client->id)
            ->where('type', 'premium_due')
            ->whereDate('event_date', $eventDate)
            ->where('status', Reminder::STATUS_PENDING)
            ->update(['status' => Reminder::STATUS_CANCELLED, 'notes' => 'Payment marked as paid by admin.']);

        return redirect()->back()->with('success', "Marked {$client->name}'s premium due ({$eventDate->format('M j, Y')}) as paid. Remaining reminders halted.");
    }
}
