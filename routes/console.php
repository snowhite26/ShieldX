<?php

use App\Mail\DeadlineReminderMail;
use App\Models\PhishingCampaign;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ── Send deadline reminders every day at 08:00 ────────────────────────────
Schedule::call(function () {
    $now = now();

    $employees = User::where('role', 'employee')
        ->where('is_active', true)
        ->with(['modules' => function ($q) use ($now) {
            $q->where('type', 'obligatoire')
              ->where(function ($q2) use ($now) {
                  $q2->where('modules.deadline', '<', $now)
                     ->orWhere('module_user.due_date', '<', $now);
              });
        }])
        ->get();

    foreach ($employees as $emp) {
        $overdueModules = [];

        foreach ($emp->modules as $module) {
            $progress = \App\Models\Progress::where('user_id', $emp->id)
                ->where('module_id', $module->id)
                ->first();

            if ($progress && $progress->status === 'completed') {
                continue;
            }

            $deadline = $module->pivot->due_date ?? $module->deadline;
            if ($deadline && $deadline < $now) {
                $overdueModules[] = [
                    'title'    => $module->title,
                    'deadline' => $deadline,
                ];
            }
        }

        if (!empty($overdueModules)) {
            Mail::to($emp->email)->send(new DeadlineReminderMail($emp->name, $overdueModules));
        }
    }
})->dailyAt('08:00')->name('send-deadline-reminders')->withoutOverlapping();

// ── Activate scheduled phishing campaigns ────────────────────────────────
Schedule::call(function () {
    PhishingCampaign::where('status', 'scheduled')
        ->where('scheduled_at', '<=', now())
        ->each(function ($campaign) {
            $campaign->update(['status' => 'active', 'started_at' => now()]);
            foreach ($campaign->results as $result) {
                \App\Jobs\SendPhishingEmailJob::dispatch($result);
            }
        });
})->everyFiveMinutes()->name('activate-scheduled-campaigns')->withoutOverlapping();
