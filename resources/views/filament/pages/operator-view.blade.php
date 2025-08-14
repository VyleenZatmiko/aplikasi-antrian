<x-filament::page>
    <div class="flex justify-center items-center min-h-[80vh]">
        <div class="w-full max-w-2xl space-y-8">

            {{-- Header --}}
            <div class="text-center space-y-1">
                <h1 class="text-4xl font-bold text-primary-600 dark:text-primary-400 tracking-tight">
                    Loket: {{ $this->counter->name ?? '-' }}
                </h1>
                <p class="text-lg text-gray-500 dark:text-gray-300">
                    Layanan: {{ $this->counter->service->name ?? '-' }}
                </p>
            </div>

            {{-- Antrian Aktif --}}
            @if ($this->counter->activeQueue)
                <div class="p-4 rounded-xl border border-dashed border-gray-300 dark:border-gray-600 space-y-4">
                    <h2 class="text-2xl font-semibold text-center text-gray-800 dark:text-gray-100">
                        Antrian Aktif:
                        <span class="text-primary-700 dark:text-primary-300 font-extrabold text-3xl">
                            {{ $this->counter->activeQueue->number }}
                        </span>
                    </h2>

                    <div class="grid grid-cols-1 gap-2 text-base text-gray-800 dark:text-gray-200">
                        <div><span class="font-semibold">Nama:</span> {{ $this->counter->activeQueue->nama }}</div>
                        <div><span class="font-semibold">Nomor HP:</span>
                            {{ $this->counter->activeQueue->nomor_whatsapp }}</div>
                        <div><span class="font-semibold">Status:</span> <span
                                class="capitalize">{{ $this->counter->activeQueue->status }}</span></div>
                        <div><span class="font-semibold">Waktu Daftar:</span>
                            {{ $this->counter->activeQueue->created_at->format('H:i') }} WIB</div>
                        <div><span class="font-semibold">Keluhan:</span> {{ $this->counter->activeQueue->alasan }}
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-yellow-100 dark:bg-yellow-200 text-yellow-800 p-4 rounded-md text-center font-medium">
                    Belum ada antrian aktif saat ini.
                </div>
            @endif

            {{-- Tombol Aksi (horizontal) --}}
            <div class="flex flex-wrap justify-center gap-4 mt-6">
                <x-filament::button color="primary" size="xl" wire:click="callNextQueue">
                    Panggil
                </x-filament::button>

                <x-filament::button color="success" size="xl" wire:click="serve" :disabled="!$this->counter->activeQueue">
                    Layani
                </x-filament::button>

                <x-filament::button color="info" size="xl" wire:click="finish" :disabled="!$this->counter->activeQueue">
                    Selesai
                </x-filament::button>

                <x-filament::button color="danger" size="xl" wire:click="cancel" :disabled="!$this->counter->activeQueue">
                    Batal
                </x-filament::button>
            </div>

        </div>
    </div>
</x-filament::page>
