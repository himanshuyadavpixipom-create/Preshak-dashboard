<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Models\MessageTemplate;

Route::middleware('auth')->get('/fix-server', function () {
    // Clear all caches
    Artisan::call('optimize:clear');
    Artisan::call('view:clear');

    // Run migrations just in case
    Artisan::call('migrate', ['--force' => true]);

    // Scan for reminders so calendar gets populated
    Artisan::call('crm:scan-reminders');

    // Sync Indian festivals for the current + next year so the calendar isn't empty
    $holidaySyncMessage = '';
    try {
        Artisan::call('crm:sync-holidays', ['year' => now()->year]);
        $out1 = trim(Artisan::output());
        Artisan::call('crm:sync-holidays', ['year' => now()->year + 1]);
        $out2 = trim(Artisan::output());
        $holidaySyncMessage = " Holiday sync: [{$out1}] [{$out2}]";
    } catch (\Exception $e) {
        // Non-fatal — holiday feed may be unreachable from this host; everything else still runs.
        $holidaySyncMessage = " Holiday sync FAILED: " . $e->getMessage();
    }

    // Seed default templates only if they don't already exist, so repeated visits
    // never silently overwrite templates the admin has since customized.
    MessageTemplate::firstOrCreate(
        ['name' => 'Default WhatsApp Birthday', 'channel' => 'whatsapp', 'reminder_type' => 'birthday'],
        ['subject' => null, 'body' => 'Hi {{client_name}}, wishing you a very Happy Birthday! Hope you have a wonderful year ahead. - Preshak CRM', 'is_active' => true, 'is_default' => true]
    );

    MessageTemplate::firstOrCreate(
        ['name' => 'Default Email Anniversary', 'channel' => 'email', 'reminder_type' => 'anniversary'],
        ['subject' => 'Happy Anniversary {{client_name}}!', 'body' => 'Dear {{client_name}},\n\nWishing you a very Happy Anniversary! May your journey together be full of love.\n\nBest Regards,\nPreshak CRM', 'is_active' => true, 'is_default' => true]
    );

    MessageTemplate::firstOrCreate(
        ['name' => 'Default SMS Premium Due', 'channel' => 'sms', 'reminder_type' => 'premium_due'],
        ['subject' => null, 'body' => 'Dear {{client_name}}, this is a reminder that your premium for policy {{policy_number}} is due on {{premium_due_date}}. Please ignore if already paid.', 'is_active' => true, 'is_default' => true]
    );

    return "Server fixed! Cache cleared, Database checked, and default templates ensured. Please refresh your dashboard." . $holidaySyncMessage;
});

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('clients/export', [ClientController::class, 'export'])->name('clients.export');
    Route::post('clients/import', [ClientController::class, 'import'])->name('clients.import');
    Route::post('clients/{client}/mark-paid', [\App\Http\Controllers\PaymentRecordController::class, 'markPaid'])->name('clients.mark-paid');
    Route::resource('clients', ClientController::class);
    Route::resource('groups', \App\Http\Controllers\GroupController::class);
    Route::get('broadcasts/create', [\App\Http\Controllers\BroadcastController::class, 'create'])->name('broadcasts.create');
    Route::post('broadcasts', [\App\Http\Controllers\BroadcastController::class, 'store'])->name('broadcasts.store');
    Route::post('reminders/dispatch-bulk', [DashboardController::class, 'bulkDispatchReminders'])->name('reminders.dispatch.bulk');
    Route::post('reminders/{id}/dispatch', [DashboardController::class, 'dispatchReminder'])->name('reminders.dispatch');
    Route::post('/reminders/scan', [DashboardController::class, 'scanReminders'])->name('reminders.scan');
    Route::resource('festivals', \App\Http\Controllers\FestivalController::class);

    // Message Templates Routes
    Route::get('/templates/{template}/preview', [App\Http\Controllers\MessageTemplateController::class, 'preview'])->name('templates.preview');
    Route::resource('templates', App\Http\Controllers\MessageTemplateController::class)->except(['show']);

    Route::get('/logs', [App\Http\Controllers\DeliveryLogController::class, 'index'])->name('logs.index');
    Route::get('/logs/{log}', [App\Http\Controllers\DeliveryLogController::class, 'show'])->name('logs.show');

    Route::get('/integrations', [App\Http\Controllers\SettingController::class, 'index'])->name('integrations.index');
    Route::post('/integrations', [App\Http\Controllers\SettingController::class, 'update'])->name('integrations.update');

    Route::get('/settings', function () {
        return view('settings.app');
    })->name('settings.index');

    Route::post('/theme', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate(['theme' => 'required|in:light,dark,system']);
        session(['theme' => $validated['theme']]);
        return response()->json(['status' => 'success']);
    })->name('theme.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
