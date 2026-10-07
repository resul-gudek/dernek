<?php

use App\Enums\MeetingStatus;
use App\Models\DuesPeriod;
use App\Models\Meeting;
use App\Services\DuesService;
use App\Services\FixedExpenseService;
use App\Services\MeetingNotifier;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('dues:mark-overdue', function (DuesService $dues) {
    $this->info($dues->markOverdue().' aidat gecikmiş olarak işaretlendi.');
})->purpose('Son ödeme tarihi geçmiş aidatları gecikmiş yapar');

Artisan::command('dues:generate {period : Aidat dönemi ID}', function (DuesService $dues, int $period) {
    $count = $dues->generateForPeriod(DuesPeriod::findOrFail($period));
    $this->info("{$count} üyeye aidat borcu oluşturuldu.");
})->purpose('Bir aidat dönemi için aktif üyeleri borçlandırır');

Schedule::command('dues:mark-overdue')->dailyAt('00:30');

// Paylaşımlı hostingde (cPanel) kalıcı kuyruk işçisi olmadığı için kuyruk her dakika cron ile boşaltılır.
Schedule::command('queue:work --stop-when-empty --max-time=50')->everyMinute()->withoutOverlapping();

Artisan::command('meetings:remind', function (MeetingNotifier $notifier) {
    $meetings = Meeting::where('status', MeetingStatus::Planned)
        ->whereNull('reminder_sent_at')
        ->whereBetween('held_at', [now(), now()->addHours(MeetingNotifier::LEAD_HOURS)])
        ->get();

    foreach ($meetings as $meeting) {
        $result = $notifier->remind($meeting);
        $this->info("{$meeting->title}: {$result['sent']} gönderildi, {$result['failed']} hatalı, {$result['skipped']} atlandı.");
    }
})->purpose('Yaklaşan toplantıların davetlilerine hatırlatma gönderir');

Schedule::command('meetings:remind')->hourly();

Artisan::command('expenses:generate', function (FixedExpenseService $expenses) {
    $this->info($expenses->generateForMonth().' sabit gider kaydı oluşturuldu.');
})->purpose('Bu ay için sabit gider ödeme kayıtlarını açar');

Artisan::command('expenses:remind', function (FixedExpenseService $expenses) {
    $this->info($expenses->sendReminders().' sabit gider için hatırlatma gönderildi.');
})->purpose('Vadesi yaklaşan / geçen sabit giderleri hatırlatır');

Schedule::command('expenses:generate')->dailyAt('00:10');
Schedule::command('expenses:remind')->dailyAt('09:00');
