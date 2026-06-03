<?php

use App\Console\Commands\BackupDatabase;
use App\Console\Commands\GenerateDailyReports;
use App\Console\Commands\ProcessNightAudit;
use App\Console\Commands\ProcessRecurringInvoices;
use App\Console\Commands\SendBookingReminders;
use App\Console\Commands\SendOverdueNotifications;
use App\Console\Commands\UpdateRoomStatus;
use Illuminate\Support\Facades\Schedule;

Schedule::command('night-audit:process')->dailyAt('23:55');
Schedule::command('bookings:send-reminders')->everyFiveMinutes();
Schedule::command('rooms:update-status')->everyMinute();
Schedule::command('reports:daily-generate')->dailyAt('23:59');
Schedule::command('backup:database')->dailyAt('02:00');
Schedule::command('invoices:send-overdue')->dailyAt('09:00');
