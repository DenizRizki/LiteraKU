@extends('layouts.admin')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                {{-- Header yang Lebih Menarik --}}
                <div class="card-header bg-gradient-primary text-white p-4">
                    <h2 class="mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-pencil-square me-3 fs-3"></i> 
                        Edit Potongan Novel
                    </h2>
                </div>

                <div class="card-body p-5">
                    {{-- Form dengan validasi visual (opsional) --}}
                    <form action="{{ route('admin.quotes.update', $quote->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Judul Novel --}}
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold text-dark"><i class="bi bi-type me-2"></i> Judul Novel <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" 
                                class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                value="{{ old('title', $quote->title) }}" 
                                placeholder="Masukkan judul novel..." 
                                required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Sumber Novel --}}
                        <div class="mb-4">
                            <label for="novel_source" class="form-label fw-bold text-dark"><i class="bi bi-book me-2"></i> Sumber Novel (Penulis/Seri)</label>
                            <input type="text" id="novel_source" name="novel_source" 
                                class="form-control @error('novel_source') is-invalid @enderror"
                                value="{{ old('novel_source', $quote->novel_source) }}" 
                                placeholder="Contoh: The Villain Wants to Live / Penulis X">
                            @error('novel_source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Isi Potongan --}}
                        <div class="mb-4">
                            <label for="content" class="form-label fw-bold text-dark"><i class="bi bi-chat-square-quote me-2"></i> Isi Potongan Novel <span class="text-danger">*</span></label>
                            <textarea id="content" name="content" rows="8" 
                                class="form-control @error('content') is-invalid @enderror" 
                                placeholder="Tulis potongan teks novel di sini..." 
                                required>{{ old('content', $quote->content) }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Upload Gambar dengan Preview dan Hapus Opsi --}}
                        <div class="mb-4 p-4 border rounded-3 bg-light">
                            <label for="image_upload" class="form-label fw-bold text-dark"><i class="bi bi-image me-2"></i> Gambar Ilustrasi (Opsional)</label>
                            <input type="file" id="image_upload" name="image" class="form-control @error('image') is-invalid @enderror">
                            
                            @if($quote->image)
                                <div class="mt-3">
                                    <p class="text-muted mb-2 small">Gambar Saat Ini:</p>
                                    <div class="d-flex align-items-end">
                                        <img src="{{ asset('storage/'.$quote->image) }}" 
                                            alt="Gambar Saat Ini" 
                                            class="rounded shadow-sm border me-3" 
                                            style="max-width: 150px; height: auto;">
                                        {{-- Anda mungkin ingin menambahkan tombol hapus gambar jika diperlukan di sini,
                                             atau menambahkan checkbox untuk menghapus gambar yang sudah ada. --}}
                                        {{-- <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="delete_image" id="delete_image">
                                            <label class="form-check-label text-danger small" for="delete_image">
                                              Hapus Gambar Saat Ini
                                            </label>
                                        </div> --}}
                                    </div>
                                </div>
                            @endif
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.home') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success px-5 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Menambahkan gaya untuk gradien pada card header */
.bg-gradient-primary {
    background: linear-gradient(45deg, #007bff, #0056b3); /* Sesuaikan warna Anda */
}
/* Menambahkan transisi pada tombol untuk efek hover yang lebih halus */
.btn {
    transition: all 0.3s ease;
}
</style>
@endsection