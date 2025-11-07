@extends('layouts.admin')

@section('title', 'Daftar Kutipan')
@section('page-title', '📘 Daftar Semua Kutipan')

@section('content')
    {{-- Pesan Sukses/Error --}}
    @if (session('success'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Tombol Tambah Kutipan --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-100">
            Total Kutipan: {{ $quotes->total() }}
        </h2>
        <a href="{{ route('admin.quotes.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                 d="M12 4v16m8-8H4" /></svg>
            Tambah Kutipan
        </a>
    </div>

    {{-- Daftar Kutipan --}}
    <div class="overflow-x-auto bg-white dark:bg-gray-900 shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-blue-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Gambar</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Judul / Sumber</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Karya</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-blue-800 uppercase tracking-wider">Kutipan Novel</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-blue-800 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 divide-y divide-blue-100 dark:divide-gray-700">
                @forelse ($quotes as $quote)
                    <tr class="hover:bg-blue-50 dark:hover:bg-gray-700 transition">
                        {{-- Gambar --}}
                        <td class="px-6 py-4">
                            @if ($quote->image)
                                <img src="{{ asset('storage/' . $quote->image) }}" alt="Cover" class="w-16 h-16 object-cover rounded-lg border">
                            @else
                                <span class="text-gray-400 italic text-sm">Tidak ada gambar</span>
                            @endif
                        </td>

                        {{-- Judul dan Sumber --}}
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $quote->title }}</div>
                            <div class="text-xs text-gray-500 italic">{{ $quote->novel_source ?? 'Tidak ada sumber' }}</div>
                        </td>

                        {{-- Karya (Admin pembuat) --}}
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                            {{ $quote->admin->name ?? 'Admin tidak diketahui' }}
                        </td>

                        {{-- Potongan Kutipan --}}
                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-200 max-w-sm truncate">
                            {{ Str::limit($quote->content, 100) }}
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 text-center space-x-2">
                            <a href="{{ route('admin.quotes.show', $quote) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Lihat</a>
                            <a href="{{ route('admin.quotes.edit', $quote) }}" class="text-yellow-500 hover:text-yellow-700 font-semibold">Edit</a>
                            <form action="{{ route('admin.quotes.destroy', $quote) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus kutipan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada kutipan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $quotes->links() }}
    </div>
@endsection
