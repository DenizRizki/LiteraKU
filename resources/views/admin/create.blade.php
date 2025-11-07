@extends('layouts.admin')

@section('title', 'Buat Kutipan Baru')
@section('page-title', '✍️ Buat Kutipan dan Pertanyaan')

@section('content')
<form action="{{ route('admin.quotes.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg border border-blue-200">
    @csrf

    {{-- Judul Kutipan --}}
    <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul</label>
        <input type="text" name="title" value="{{ old('title') }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
        @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Sumber Novel --}}
    <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Sumber Novel (Opsional)</label>
        <input type="text" name="novel_source" value="{{ old('novel_source') }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400">
    </div>

    {{-- Gambar Kutipan --}}
    <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Kutipan (Opsional)</label>
        <input type="file" name="image" accept="image/*" class="w-full p-2 border rounded-lg">
        @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Potongan Kutipan --}}
    <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Isi Kutipan Novel</label>
        <textarea name="content" rows="4" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>{{ old('content') }}</textarea>
        @error('content') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Pertanyaan untuk murid --}}
    <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Pertanyaan untuk Murid</label>
        <textarea name="question_text" rows="2" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" required>{{ old('question_text') }}</textarea>
        @error('question_text') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Nilai Poin --}}
    <div class="mb-6">
        <label class="block text-sm font-semibold text-gray-700 mb-2">Poin untuk Jawaban</label>
        <input type="number" name="points_value" value="{{ old('points_value', 10) }}" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400" min="1" required>
        @error('points_value') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Tombol Submit --}}
    <div class="flex justify-end">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Simpan</button>
    </div>
</form>
@endsection
