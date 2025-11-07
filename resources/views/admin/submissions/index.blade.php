@extends('layouts.admin')

@section('page-title', 'Daftar Jawaban Siswa')

@section('content')
<div class="bg-white shadow-lg rounded-xl p-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">📘 Daftar Jawaban Siswa</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-700 border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-6 py-3 text-left">Nama Siswa</th>
                    <th class="px-6 py-3 text-left">Quote</th>
                    <th class="px-6 py-3 text-left">Jawaban</th>
                    <th class="px-6 py-3 text-center">Poin Saat Ini</th>
                    <th class="px-6 py-3 text-center">Beri Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($submissions as $submission)
                    <tr class="border-b hover:bg-blue-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $submission->user->name }}</td>
                        <td class="px-6 py-4 italic text-gray-600">“{{ $submission->quote->content }}”</td>
                        <td class="px-6 py-4">{{ $submission->answer_text }}</td>
                        <td class="px-6 py-4 text-center font-semibold text-blue-700">
                            {{ $submission->points_awarded ?? 0 }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if(!$submission->is_reviewed)
                               <form action="{{ route('admin.submissions.score', $submission->id) }}" method="POST">
    @csrf
    <input type="number" name="points" min="0" placeholder="Masukkan poin">
    <button type="submit" class="btn btn-success">Kirim</button>
</form>

                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    ✅ Sudah Dinilai
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach

                @if ($submissions->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500 italic">
                            Belum ada jawaban siswa yang dikirim.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
