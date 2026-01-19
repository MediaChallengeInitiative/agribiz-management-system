<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotificationService;

class SendScheduledNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-scheduled {--type=all : Type of notifications to send (reminders, overdue, anniversaries, all)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled notifications for loans, anniversaries, and other alerts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $notificationService = new NotificationService();
        $type = $this->option('type');

        $this->info('Starting scheduled notifications...');

        $totalSent = 0;

        if ($type === 'all' || $type === 'reminders') {
            $this->info('Sending loan reminder notifications...');
            $remindersSent = $notificationService->sendLoanReminderNotifications();
            $this->info("Sent {$remindersSent} loan reminder notifications.");
            $totalSent += $remindersSent;
        }

        if ($type === 'all' || $type === 'overdue') {
            $this->info('Sending overdue loan notifications...');
            $overdueSent = $notificationService->sendOverdueLoansNotifications();
            $this->info("Sent {$overdueSent} overdue loan notifications.");
            $totalSent += $overdueSent;
        }

        if ($type === 'all' || $type === 'anniversaries') {
            $this->info('Sending work anniversary notifications...');
            $anniversariesSent = $notificationService->sendBirthdayNotifications();
            $this->info("Sent {$anniversariesSent} work anniversary notifications.");
            $totalSent += $anniversariesSent;
        }

        $this->info("Total notifications sent: {$totalSent}");
        $this->info('Scheduled notifications completed successfully!');

        return 0;
    }
}
