<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LiteraKU</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <!-- KIRI: Teks + Tombol -->
        <div class="flex flex-col justify-center items-center lg:items-start lg:w-1/2 px-10 py-20 bg-white">
            <h1 class="text-4xl lg:text-5xl font-bold mb-6 text-center lg:text-left text-blue-700">
                Selamat Datang di <span class="text-gray-900">LiteraKU</span>
            </h1>
            <p class="text-lg text-gray-600 mb-10 text-center lg:text-left max-w-md">
                Platform literasi digital yang membantu siswa meningkatkan minat baca dengan cara yang menyenangkan dan interaktif.
            </p>

            <div class="flex flex-col items-center w-full max-w-xs">
                <!-- Tombol Login -->
                <a href="{{ route('login') }}" 
                   class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg text-center transition duration-200">
                    Masuk
                </a>

                <!-- Pembatas -->
                <div class="my-4 text-gray-500 font-medium">atau</div>

                <!-- Tombol Register -->
                <a href="{{ route('register') }}" 
                   class="w-full border-2 border-blue-700 hover:bg-blue-700 hover:text-white text-blue-700 font-semibold py-3 rounded-lg text-center transition duration-200">
                    Daftar Akun Baru
                </a>
            </div>
        </div>

        <!-- KANAN: Gambar -->
       <div class="hidden lg:flex lg:w-1/2 relative">
    <img src="{{ asset('/images/unnamed.jpg') }}" 
         alt="Ilustrasi Membaca" 
         class="object-cover w-full h-full">

    <!-- Overlay gelap -->
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
</div>


    </div>
</body>
</html>
