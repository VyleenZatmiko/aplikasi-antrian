<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 py-10 px-4">
    @if (session('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif
    <div class="max-w-7xl mx-auto">
        <div class="flex gap-6">
            <div class="w-1/2">
                @if (session('success_data'))
                    @php $queue = session('success_data'); @endphp
                    <div class="bg-white p-6 rounded-xl text-center shadow-lg border border-gray-300">
                        <h2 class="text-2xl font-bold text-blue-700 mb-4"> Pendaftaran Berhasil!</h2>
                        <p class="text-gray-700 mb-2">Antrian untuk, <strong>{{ $queue['nama'] }}</strong>!</p>
                        <div class="bg-blue-50 text-blue-900 p-4 rounded mb-4">
                            <p class="text-lg">Nomor Antrian :</p>
                            <p class="text-4xl font-bold tracking-widest">{{ $queue['number'] }}</p>
                            <p class="mt-2 text-sm text-gray-600">Layanan:
                                <strong>{{ $queue->service->name ?? '' }}</strong>
                            </p>
                        </div>
                        <a href="{{ route('admin.queue.store') }}"
                            class="inline-block bg-blue-500 text-white px-6 py-2 rounded shadow hover:bg-blue-600 transition">
                            Buat Antrian Baru
                        </a>
                    </div>
                @else
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-300">
                        <h1 class="text-3xl text-center font-bold mb-6 text-gray-800"> PENDAFTARAN ANTRIAN</h1>
                        <p class="text-sm text-center text-gray-500 mb-6">Isi formulir berikut untuk mengambil nomor
                            antrian.</p>
                        <form method="POST" action="{{ route('admin.queue.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Nama</label>
                                <input type="text" name="nama" required
                                    class="w-full border border-black px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                                <input type="text" name="nomor_whatsapp" placeholder="08xxxxxxx" required
                                    class="w-full border border-black px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Pilih Layanan</label>
                                <select name="service_id" required
                                    class="w-full border border-black px-4 py-2 rounded-md bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="" disabled selected>-- Pilih Layanan --</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Keluhan</label>
                                <textarea name="alasan" rows="3" required
                                    class="w-full border border-black px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>
                            </div>
                            <div class="text-right">
                                <button id="submitBtn" type="submit"
                                    class="bg-blue-500 text-white px-4 py-2 rounded flex items-center justify-center gap-2"
                                    disabled>
                                    <svg id="spinner" class="hidden w-5 h-5 animate-spin text-white" fill="none"
                                        viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span id="buttonText">Ambil Nomor Antrian</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <div class="w-1/2">
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-300 h-full">
                    <!-- Header dan tombol -->
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800"> Daftar Antrian Hari Ini</h2>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('queues.clear') }}"
                                onsubmit="return confirm('Yakin ingin menghapus semua antrian?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                    Hapus Semua
                                </button>
                            </form>
                            <a href="{{ url()->current() }}"
                                class="bg-gray-300 text-gray-800 px-3 py-1 rounded hover:bg-gray-400 text-sm">
                                Refresh
                            </a>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-y-auto max-h-[600px]">
                        <table class="w-full text-sm text-left border border-gray-300">
                            <thead class="bg-gray-100 text-gray-700 sticky top-0 z-10">
                                <tr>
                                    <th class="px-4 py-2 border-b">Nomor Antrian</th>
                                    <th class="px-4 py-2 border-b">Layanan</th>
                                    <th class="px-4 py-2 border-b text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($queues as $queue)
                                    <tr class="border-t hover:bg-gray-50">
                                        <td class="px-4 py-2 font-bold text-gray-800">{{ $queue->number }}</td>
                                        <td class="px-4 py-2 text-gray-600">{{ $queue->service->name ?? '-' }}</td>
                                        <td class="px-4 py-2 text-right">
                                            <button onclick="printAntrian('{{ $queue->id }}')"
                                                class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm">
                                                Print
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada
                                            antrian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $queues->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT UNTUK SUBMIT DAN PRINT -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector("form");
            const submitBtn = document.getElementById("submitBtn");
            const spinner = document.getElementById("spinner");
            const buttonText = document.getElementById("buttonText");

            if (submitBtn) submitBtn.disabled = false;

            if (form) {
                form.addEventListener("submit", function() {
                    submitBtn.disabled = true;
                    spinner.classList.remove("hidden");
                    buttonText.textContent = "Memproses...";
                });
            }
        });

        function printAntrian(queueId) {
            // Kirim data ke JS cetak thermal
            window.dispatchEvent(new CustomEvent('print-antrian', {
                detail: {
                    id: queueId
                }
            }));
        }
    </script>

    <!-- Include thermal printer script -->
    <script src="/js/thermal-print.js"></script>
</body>

</html>
