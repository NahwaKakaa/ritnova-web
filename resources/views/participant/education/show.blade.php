@extends('layouts.participant', ['title' => $article->title])

@section('content')
    <article class="mx-auto max-w-[44rem]" @if ($read && ! $read->completed_at) data-article-timer="{{ route('education.heartbeat', $article) }}" @endif>
        <a href="{{ route('education.index') }}" class="btn-ghost btn-sm mb-6 -ml-3.5"><x-icon name="arrow-left" class="h-4 w-4" />Semua artikel</a>
        <p class="eyebrow">Edukasi Kesehatan Tidur · Minggu {{ $article->week }}</p>
        <h1 class="page-title mt-2">{{ $article->title }}</h1>
        <p class="mt-3 text-sm muted">{{ $article->read_estimate }} membaca</p>

        @if ($article->isReady())
            <div class="article-body mt-8">{!! $article->html() !!}</div>

            <div class="mt-12 border-t border-ink/10 pt-8">
                @if ($read?->completed_at)
                    <p class="flex items-center gap-2 font-semibold text-mint-deep"><x-icon name="check" class="h-5 w-5" />Sudah ditandai dibaca pada {{ $read->completed_at->translatedFormat('j F Y, H.i') }} WITA</p>
                @else
                    <form method="POST" action="{{ route('education.complete', $article) }}">
                        @csrf
                        <button class="btn-primary"><x-icon name="check" class="h-4 w-4" />Tandai Sudah Dibaca</button>
                    </form>
                @endif
            </div>
        @else
            <div class="card-quiet mt-8">
                <p class="font-semibold">Konten sedang disiapkan tim peneliti.</p>
                <p class="mt-1 text-sm muted">Silakan kembali lagi nanti.</p>
            </div>
        @endif
    </article>
@endsection
