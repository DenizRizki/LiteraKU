<x-app-layout>

    <!-- Hero Section -->
    <section class="relative bg-blue-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-4xl font-extrabold mb-4">Selamat Datang di Dunia Literasi!</h1>
            <p class="text-lg text-blue-100 mb-6">
                Temukan potongan cerita menarik dan uji pemahamanmu lewat pertanyaan seru setiap harinya.
            </p>
            <a href="#tema-hari-ini" 
               class="bg-white text-blue-900 font-semibold px-6 py-3 rounded-lg hover:bg-blue-100 transition">
               Mulai Baca Sekarang
            </a>
        </div>

        <!-- Kartu poin di Hero -->
        <div class="absolute top-6 right-6 bg-white text-blue-700 shadow-lg rounded-xl p-4 w-52">
            <h3 class="font-semibold text-sm">Total Poin Kamu</h3>
            <p class="text-3xl font-extrabold mt-2">{{ Auth::user()->total_points ?? 0 }}</p>
            <p class="text-xs text-gray-500">Terus tingkatkan literasimu 📖</p>
        </div>

        <div class="absolute bottom-0 left-0 right-0 h-12 bg-white rounded-t-[50%]"></div>
    </section>

    <!-- About Us -->
    <section id="about" class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-blue-600 mb-4">Tentang Kami</h2>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                Kami menyediakan platform belajar membaca dan memahami teks secara interaktif. 
                Siswa dapat membaca potongan novel pilihan dan menjawab pertanyaan pemahaman 
                untuk meningkatkan literasi secara menyenangkan.
            </p>
        </div>

        <!-- Kartu poin di bawah About Us -->
        <div class="max-w-4xl mx-auto mt-10">
            <div class="bg-blue-50 border border-blue-200 shadow-md rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-blue-700 mb-2">🎯 Poin Literasi Kamu</h3>
                    <p class="text-gray-600">Terus baca dan jawab pertanyaan agar poinmu meningkat!</p>
                </div>
                <div class="bg-blue-600 text-white rounded-xl px-6 py-4 text-center mt-4 md:mt-0">
                    <p class="text-2xl font-extrabold">{{ Auth::user()->total_points ?? 0 }}</p>
                    <p class="text-sm font-medium text-blue-100">Total Poin</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tema Baca Hari Ini -->
    <section id="tema-hari-ini" class="bg-gradient-to-b from-blue-50 to-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-blue-700 mb-12">
            📚 Tema Baca Hari Ini
        </h2>

        <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-10">
            @forelse($quotes as $quote)
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2 relative">

                    <!-- Gambar dengan overlay -->
                    <div class="relative h-52 overflow-hidden">
                        @if($quote->image)
                            <img src="{{ asset('storage/'.$quote->image) }}" 
                                 alt="{{ $quote->title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center text-blue-700 text-lg font-semibold">
                                Tidak Ada Gambar
                            </div>
                        @endif
                        <!-- Overlay gelap transparan -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>

                        <!-- Badge kategori -->
                        <div class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                            {{ $quote->novel_source ?? 'Literasi' }}
                        </div>
                    </div>

                    <!-- Konten -->
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-blue-700 transition">
                            {{ $quote->title }}
                        </h3>
                        <p class="text-gray-600 text-sm line-clamp-3 mb-3">
                            {{ Str::limit($quote->content, 120) }}
                        </p>

                        <div class="flex items-center justify-between text-xs text-gray-400 mb-4">
                            <span>👤 {{ $quote->admin->name ?? 'Admin' }}</span>
                            <span>{{ $quote->created_at->format('d M Y') }}</span>
                        </div>

                        <a href="{{ route('student.read', $quote->id) }}" 
                           class="block w-full text-center bg-blue-600 text-white py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                           📖 Kerjakan Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-600 col-span-3">Belum ada tema hari ini</p>
            @endforelse
        </div>
    </div>
</section>


    {{-- ========================================= --}}
{{-- SECTION: Reward Certificates --}}
{{-- ========================================= --}}
@php
    $user = Auth::user();
    $points = $user->total_points ?? 0;
@endphp

<section class="mt-16">
    <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">
        🎖️ Sertifikat Reward Bacaan
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">

        {{-- Sertifikat 100 Poin --}}
        <div class="relative bg-white rounded-2xl shadow-lg p-8 border-4 border-yellow-400 transition-all duration-300 {{ $points < 100 ? 'grayscale blur-sm opacity-70' : '' }}">
            <h3 class="text-xl font-bold text-yellow-600 text-center mb-2">Certificate of Reading</h3>
            <p class="text-center text-gray-600">This is to certify that</p>
            <p class="text-center mt-2 text-2xl font-semibold text-gray-900">{{ $user->name }}</p>
            <p class="text-center mt-2 text-gray-700">has achieved</p>
            <p class="text-center text-3xl font-extrabold text-yellow-500">
                {{ $points >= 100 ? '100 Points' : 'Locked' }}
            </p>
            <p class="text-center mt-4 text-sm text-gray-500">Awarded by LiteraKU Reading Program</p>

            @if ($points >= 100)
                <span class="absolute top-3 right-4 text-green-500 font-bold text-sm">✅ Unlocked</span>
            @else
                <span class="absolute top-3 right-4 text-red-500 font-bold text-sm">🔒 Locked</span>
            @endif
        </div>

        {{-- Sertifikat 200 Poin --}}
        <div class="relative bg-white rounded-2xl shadow-lg p-8 border-4 border-blue-500 transition-all duration-300 {{ $points < 200 ? 'grayscale blur-sm opacity-70' : '' }}">
            <h3 class="text-xl font-bold text-blue-600 text-center mb-2">Certificate of Excellence</h3>
            <p class="text-center text-gray-600">Proudly presented to</p>
            <p class="text-center mt-2 text-2xl font-semibold text-gray-900">{{ $user->name }}</p>
            <p class="text-center mt-2 text-gray-700">for reaching</p>
            <p class="text-center text-3xl font-extrabold text-blue-500">
                {{ $points >= 200 ? '200 Points' : 'Locked' }}
            </p>
            <p class="text-center mt-4 text-sm text-gray-500">Awarded by LiteraKU Reading Program</p>

            @if ($points >= 200)
                <span class="absolute top-3 right-4 text-green-500 font-bold text-sm">✅ Unlocked</span>
            @else
                <span class="absolute top-3 right-4 text-red-500 font-bold text-sm">🔒 Locked</span>
            @endif
        </div>

    </div>

    <p class="mt-10 text-center text-gray-600">
        Total Poin Kamu: <span class="font-bold text-gray-900">{{ $points }}</span>
    </p>
</section>

</x-app-layout>
