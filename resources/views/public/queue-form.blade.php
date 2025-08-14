<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 py-10">

    @if (session('success_data'))
        @php $queue = session('success_data'); @endphp

        <div class="max-w-lg mx-auto bg-white p-6 rounded-xl text-center shadow-lg border border-gray-300 mt-10">
            <h2 class="text-2xl font-bold text-blue-700 mb-4"> Pendaftaran Berhasil!</h2>
            <p class="text-gray-700 mb-2">Terima kasih, <strong>{{ $queue['nama'] }}</strong>!</p>

            <div class="bg-blue-50 text-blue-900 p-4 rounded mb-4">
                <p class="text-lg">Nomor Antrian Anda:</p>
                <p class="text-4xl font-bold tracking-widest">{{ $queue['number'] }}</p>
                <p class="mt-2 text-sm text-gray-600">Untuk layanan:
                    <strong>{{ $queue->service->name ?? '' }}</strong>
                </p>
            </div>

            <p class="text-sm text-gray-600 mb-6">Silakan tunggu hingga nomor Anda dipanggil. Simpan nomor ini
                baik-baik.</p>

            <a href="{{ route('queue.store') }}"
                class="inline-block bg-blue-500 text-white px-6 py-2 rounded shadow hover:bg-blue-600 transition">
                Ambil Antrian Baru
            </a>
        </div>
    @else
        <div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow-lg border border-gray-300 mt-10">
            <h1 class="text-3xl text-center font-bold mb-6 text-gray-800"> PENDAFTARAN ANTRIAN</h1>
            <p class="text-sm text-center text-gray-500 mb-6">Isi formulir berikut untuk mengambil nomor antrian.</p>

            <form method="POST" action="{{ route('queue.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama</label>
                    <input type="text" name="nama"
                        class="w-full border border-black px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="nomor_whatsapp" placeholder="08xxxxxxx"
                        class="w-full border border-black px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Pilih Layanan</label>
                    <select name="service_id"
                        class="w-full border border-black px-4 py-2 rounded-md bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="" disabled selected>-- Pilih Layanan --</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Keluhan</label>
                    <textarea name="alasan" rows="3"
                        class="w-full border border-black px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                        required></textarea>
                </div>

                <div class="text-right">
                    <button id="submitBtn" type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded flex items-center justify-center gap-2"
                        disabled>
                        <svg id="spinner" class="hidden w-5 h-5 animate-spin text-white" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                            </path>
                        </svg>
                        <span id="buttonText">Ambil Nomor Antrian</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector("form");
            const submitBtn = document.getElementById("submitBtn");
            const spinner = document.getElementById("spinner");
            const buttonText = document.getElementById("buttonText");

            submitBtn.disabled = false;

            form.addEventListener("submit", function() {
                submitBtn.disabled = true;
                spinner.classList.remove("hidden");
                buttonText.textContent = "Memproses...";
            });
        });
    </script>


</body>

</html>
