<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Service;
use Illuminate\Http\Request;

class DaftarAdminController extends Controller
{
    public function create()
    {
        $services = Service::all();
        $queues = Queue::with('service')
            ->whereDate('created_at', now()->toDateString())
            ->latest()
            ->paginate(10);

        return view('filament.pages.queue-kiosk', compact('services', 'queues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_whatsapp' => 'required|string|max:20',
            'alasan' => 'required|string|max:500',
            'service_id' => 'required|exists:services,id',
        ]);

        $service = Service::findOrFail($request->service_id);
        $today = now()->toDateString();

        // Ambil antrian terakhir hari ini untuk layanan yang sama
        $lastQueue = Queue::where('service_id', $service->id)
            ->whereDate('created_at', $today)
            ->orderByDesc('id')
            ->first();

        // Ambil nomor terakhir (tanpa prefix)
        $lastNumber = 0;
        if ($lastQueue) {
            $prefixLength = strlen($service->prefix);
            $lastNumber = intval(substr($lastQueue->number, $prefixLength));
        }

        $nextNumber = $lastNumber + 1;
        $formattedNumber = $service->prefix . str_pad($nextNumber, $service->padding, '0', STR_PAD_LEFT);

        // Simpan ke database
        $queue = Queue::create([
            'nama' => $request->nama,
            'nomor_whatsapp' => preg_replace('/^08/', '628', $request->nomor_whatsapp),
            'alasan' => $request->alasan,
            'service_id' => $service->id,
            'number' => $formattedNumber,
            'status' => 'waiting',
        ]);

        return redirect()->route('admin.queue.form')->with('success_data', $queue);
    }
}
