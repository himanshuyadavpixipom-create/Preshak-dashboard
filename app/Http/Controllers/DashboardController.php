<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ReminderService;
use App\Models\Client;
use App\Models\Festival;
use App\Models\Reminder;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(ReminderService $reminderService)
    {
        $today = Carbon::today();
        
        // Month boundaries for calendar
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();
        
        // Fetch Stats
        $totalClients = Client::count();
        $messagesSent = \App\Models\DeliveryLog::where('status', 'sent')->count();
        $pendingReminders = Reminder::where('status', 'pending')->count();
        $failedDeliveries = \App\Models\DeliveryLog::where('status', 'failed')->count();

        // Payment Status Tracker (current month, by due date)
        $monthPayments = \App\Models\PaymentRecord::whereBetween('due_date', [$startOfMonth, $endOfMonth])->get();
        $paymentStats = [
            'paid' => $monthPayments->where('status', \App\Models\PaymentRecord::STATUS_PAID)->count(),
            'overdue' => $monthPayments->where('status', '!=', \App\Models\PaymentRecord::STATUS_PAID)
                ->filter(fn ($p) => $p->due_date->isBefore($today))->count(),
            'pending' => $monthPayments->where('status', '!=', \App\Models\PaymentRecord::STATUS_PAID)
                ->filter(fn ($p) => ! $p->due_date->isBefore($today))->count(),
        ];

        // Fetch Month Events (Reminders & Festivals)
        $monthReminders = Reminder::with('client')
            ->whereBetween('reminder_date', [$startOfMonth, $endOfMonth])
            ->get();
            
        $monthFestivals = Festival::whereBetween('festival_date', [$startOfMonth, $endOfMonth])
            ->get();

        // Build Calendar Array
        $calendarDays = [];
        $startGrid = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
        $endGrid = $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY);
        
        for ($date = $startGrid->copy(); $date->lte($endGrid); $date->addDay()) {
            $dateString = $date->format('Y-m-d');
            $isCurrentMonth = $date->month === $today->month;
            $isToday = $date->isToday();
            
            $dayEvents = [];
            
            foreach ($monthReminders as $rem) {
                if ($rem->reminder_date->format('Y-m-d') === $dateString) {
                    $clientName = $rem->client->name ?? 'Unknown';
                    $typeFormatted = str_replace('_', ' ', ucfirst($rem->type));
                    
                    $details = '';
                    if ($rem->type === 'premium_due' && $rem->client) {
                        $details = 'Policy: ' . ($rem->client->policy_name ?? 'N/A') . ' (' . ($rem->client->policy_number ?? 'N/A') . ')';
                    } elseif ($rem->type === 'anniversary') {
                        $details = 'Wedding Anniversary';
                    } else {
                        $details = 'Date of Birth';
                    }

                    $hue = match ($rem->type) {
                        'birthday' => 'rose',
                        'anniversary' => 'violet',
                        'premium_due' => 'teal',
                        default => 'terracotta',
                    };
                    $reminderColors = [
                        'rose' => 'bg-avatar-rose-600',
                        'violet' => 'bg-avatar-violet-600',
                        'teal' => 'bg-avatar-teal-600',
                        'terracotta' => 'bg-avatar-terracotta-600',
                    ];

                    $dayEvents[] = [
                        'id' => 'rem_'.$rem->id,
                        'type' => 'reminder',
                        'hue' => $hue,
                        'title' => $clientName . ' ' . ucwords($typeFormatted),
                        'details' => $details,
                        'color' => $reminderColors[$hue]
                    ];
                }
            }

            foreach ($monthFestivals as $fest) {
                if ($fest->festival_date->format('Y-m-d') === $dateString) {
                    $dayEvents[] = [
                        'id' => 'fest_'.$fest->id,
                        'type' => 'festival',
                        'hue' => 'amber',
                        'title' => $fest->name,
                        'details' => 'Festival / Holiday',
                        'color' => 'bg-avatar-amber-600'
                    ];
                }
            }
            
            $calendarDays[] = [
                'date' => $date->copy(),
                'day' => $date->day,
                'isCurrentMonth' => $isCurrentMonth,
                'isToday' => $isToday,
                'events' => $dayEvents,
            ];
        }

        // Upcoming stuff for the widget
        $upcomingFestivals = Festival::where('festival_date', '>=', $today)
            ->orderBy('festival_date', 'asc')
            ->take(5)
            ->get();

        // Action Required only shows today's (or still-future-dated) pending items,
        // not the historical backlog of anything ever left unsent.
        $pendingRemindersList = Reminder::with('client')
            ->where('status', 'pending')
            ->whereDate('reminder_date', '>=', $today)
            ->orderBy('reminder_date')
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'messagesSent',
            'pendingReminders',
            'failedDeliveries',
            'calendarDays',
            'upcomingFestivals',
            'pendingRemindersList',
            'paymentStats',
            'today'
        ));
    }

    public function dispatchReminder($id, \App\Services\MessageDispatchService $dispatchService)
    {
        $reminder = Reminder::findOrFail($id);
        
        if ($reminder->status === Reminder::STATUS_PENDING) {
            $reminder->update(['status' => Reminder::STATUS_PROCESSING]);
            
            try {
                $dispatchService->dispatch($reminder);
                return redirect()->back()->with('success', 'Message sent successfully on configured channels!');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to send message: ' . $e->getMessage());
            }
        }
        
        return redirect()->back()->with('error', 'Reminder is already processed or sent.');
    }

    public function bulkDispatchReminders(Request $request, \App\Services\MessageDispatchService $dispatchService)
    {
        $validated = $request->validate([
            'reminder_ids' => 'required|array',
            'reminder_ids.*' => 'exists:reminders,id'
        ]);

        $reminders = Reminder::whereIn('id', $validated['reminder_ids'])
            ->where('status', Reminder::STATUS_PENDING)
            ->get();

        if ($reminders->isEmpty()) {
            return redirect()->back()->with('error', 'No valid pending reminders selected.');
        }

        $successCount = 0;
        $failCount = 0;

        foreach ($reminders as $reminder) {
            $reminder->update(['status' => Reminder::STATUS_PROCESSING]);
            try {
                $dispatchService->dispatch($reminder);
                $successCount++;
            } catch (\Exception $e) {
                $failCount++;
                $reminder->update(['status' => Reminder::STATUS_FAILED, 'notes' => $e->getMessage()]);
            }
        }

        if ($failCount > 0) {
            return redirect()->back()->with('success', "{$successCount} sent successfully. {$failCount} failed. Check delivery logs for details.");
        }

        return redirect()->back()->with('success', "{$successCount} reminders sent successfully on configured channels!");
    }
    public function scanReminders()
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('crm:scan-reminders');
            return redirect()->back()->with('success', 'Reminders scanned and updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to scan reminders: ' . $e->getMessage());
        }
    }
}
