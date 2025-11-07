@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        @if($quote->image)
            <img src="{{ asset('storage/'.$quote->image) }}" 
                 alt="Novel Image" 
                 class="card-img-top" 
                 style="object-fit: cover; height: 350px;">
        @endif

        <div class="card-body p-4">
            <h2 class="fw-bold text-primary mb-3">{{ $quote->title }}</h2>

            <div class="mb-3 text-muted">
                <i class="bi bi-book"></i> 
                <strong>Sumber Novel:</strong> {{ $quote->novel_source ?? '-' }}
            </div>

            <div class="mb-4">
                <h5 class="fw-semibold text-secondary mb-2">
                    <i class="bi bi-chat-square-quote"></i> Isi Kutipan:
                </h5>
                <div class="p-3 bg-light border rounded">
                    {!! nl2br(e($quote->content)) !!}
                </div>
            </div>

            <hr class="my-4">

            <h4 class="fw-semibold text-dark mb-3">
                <i class="bi bi-question-circle"></i> Pertanyaan Terkait
            </h4>

            @if($quote->questions->count() > 0)
                <div class="list-group">
                    @foreach($quote->questions as $q)
                        <div class="list-group-item list-group-item-action border-0 shadow-sm mb-2 rounded-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>{{ $q->question_text }}</span>
                                <span class="badge bg-primary">{{ $q->points_value }} poin</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted fst-italic">
                    <i class="bi bi-exclamation-circle"></i> Tidak ada pertanyaan untuk novel ini.
                </p>
            @endif

            <div class="mt-4 text-end">
                <a href="{{ route('admin.home') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
