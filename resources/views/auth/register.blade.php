<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Literaku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <!-- Header Biru -->
    <header class="bg-blue-900 py-6 flex justify-center">
        <div class="text-center">
            <h1 class="text-white text-sm font-medium leading-tight">
                KEMENTERIAN KETENAGAKERJAAN<br>REPUBLIK INDONESIA
            </h1>
        </div>
    </header>

    <!-- Register Card -->
    <main class="flex flex-col justify-center items-center min-h-[80vh]">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md -mt-24">
            <h2 class="text-2xl font-semibold text-center mb-6">Daftar Akun</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-medium mb-1">
                        Nama Lengkap
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-medium mb-1">
                        Alamat Email
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-gray-700 text-sm font-medium mb-1">
                        Password
                    </label>
                    <input id="password" type="password" name="password" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-gray-700 text-sm font-medium mb-1">
                        Konfirmasi Password
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    @error('password_confirmation')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        Daftar Sebagai
                    </label>

                    <div class="flex items-center gap-6">
                        <!-- Admin -->
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="role" value="admin"
                                class="text-blue-700 focus:ring-blue-700"
                                {{ old('role') == 'admin' ? 'checked' : '' }} required>
                            <span class="ml-2 text-gray-700 text-sm">Admin</span>
                        </label>

                        <!-- Murid -->
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="role" value="student"
                                class="text-blue-700 focus:ring-blue-700"
                                {{ old('role') == 'student' || old('role') == null ? 'checked' : '' }} required>
                            <span class="ml-2 text-gray-700 text-sm">Murid</span>
                        </label>
                    </div>

                    @error('role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol -->
                <button type="submit"
                    class="w-full bg-blue-900 text-white py-2 rounded-md font-semibold hover:bg-blue-800 transition">
                    Daftar Sekarang
                </button>

                <p class="text-center text-sm text-gray-600 mt-4">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline">
                        Masuk Sekarang
                    </a>
                </p>
            </form>
        </div>
    </main>

</body>
</html>
