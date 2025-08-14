<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Counter;
use App\Models\Service;
use App\Models\Queue;
use Filament\Actions\Action;
use App\Services\QueueService;
use Illuminate\Support\Facades\Http;
use Filament\Notifications\Notification;

class OperatorView extends Page
{
    protected static string $view = 'filament.pages.operator-view';

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $title = 'Operator';

    protected static ?string $navigationGroup = 'Fitur Layanan';

    public ?Counter $counter = null;

public function mount(): void
{
    $this->counter = auth()->user()
        ->counter()
        ->with('service')
        ->first();

    if (!$this->counter) {
        abort(403, 'Anda tidak memiliki akses ke loket manapun.');
    }
}


    public function getPollingInterval(): ?string
    {
        return '5s';
    }

    public function callNextQueue(): void
    {
        $nextQueue = app(QueueService::class)->callNextQueue($this->counter->id);

        if (!$nextQueue) {
            Notification::make()
                ->title('Tidak ada antrian berikutnya.')
                ->danger()
                ->send();
            return;
        }

            $nextQueue->update(['called_at' => null]);

        // Kirim notifikasi WhatsApp ke antrian berikutnya (optional)
        $upcomingQueue = \App\Models\Queue::where('service_id', $nextQueue->service_id)
            ->whereDate('created_at', today())
            ->where('number', '>', $nextQueue->number)
            ->where('status', 'waiting')
            ->orderBy('number')
            ->first();

        if ($upcomingQueue && $upcomingQueue->nomor_whatsapp) {
            $waNumber = preg_replace('/^0/', '62', $upcomingQueue->nomor_whatsapp);
            $message = "Halo {$upcomingQueue->nama}, nomor antrian Anda: {$upcomingQueue->number} untuk layanan {$upcomingQueue->service->name} akan segera dipanggil. Segera menuju lobby untuk menunggu dipanggil";

            Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN'),
            ])->post('https://api.fonnte.com/send', [
                'target' => $waNumber,
                'message' => $message,
            ]);
        }

        $this->dispatch('queue-called');

        Notification::make()
            ->title("Antrian {$nextQueue->number} telah dipanggil.")
            ->success()
            ->send();
    }

    public function serve(): void
    {
        $activeQueue = $this->counter->activeQueue;
        if ($activeQueue) {
            app(QueueService::class)->serveQueue($activeQueue);
        }
    }

    public function finish(): void
    {
        $activeQueue = $this->counter->activeQueue;
        if ($activeQueue && $activeQueue->status === 'serving') {
            app(QueueService::class)->finishQueue($activeQueue);
        }
    }

    public function cancel(): void
    {
        $activeQueue = $this->counter->activeQueue;
        if ($activeQueue) {
            app(QueueService::class)->cancelQueue($activeQueue);
        }
    }
    
}
