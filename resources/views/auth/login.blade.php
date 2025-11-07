<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Literaku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <!-- Header Biru -->
    <header class="bg-blue-900 py-6 flex justify-center">
        <div class="text-center">
            <h1 class="text-white text-sm font-medium leading-tight">
                LITERAKU INDO OFFICIAL 
            </h1>
        </div>
    </header>

    <!-- Form Card -->
    <main class="flex flex-col justify-center items-center min-h-[80vh]">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md -mt-24">
            <h2 class="text-2xl font-semibold text-center mb-6">Masuk</h2>

            @if (session('status'))
                <div class="mb-4 text-green-600 text-center text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-medium mb-1">
                        No. KTP / Alamat Email
                    </label>
                    <input type="email" name="email" id="email" required autofocus
                        value="{{ old('email') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-medium mb-1">
                        Password
                    </label>
                    <input type="password" name="password" id="password" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Masuk -->
                <button type="submit"
                    class="w-full bg-blue-900 text-white py-2 rounded-md font-semibold hover:bg-blue-800 transition">
                    Masuk Sekarang
                </button>

                <!-- Lupa Password -->
                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-700 hover:underline">
                            Lupa Password?
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Register -->
        <p class="mt-6 text-sm text-gray-700">
            Tidak memiliki akun?
            <a href="{{ route('register') }}" class="text-blue-700 font-semibold hover:underline">
                Daftar Sekarang
            </a>
        </p>
    </main>

</body>
</html>
