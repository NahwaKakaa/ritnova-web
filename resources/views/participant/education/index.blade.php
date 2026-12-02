@extends('layouts.participant', ['title' => 'Edukasi Kesehatan Tidur'])

@section('content')
    <div class="mb-8 max-w-2xl">
        <h1 class="page-title">Edukasi Kesehatan Tidur</h1>
        <p class="mt-2 muted">Empat artikel singkat tentang tidur sehat. Satu artikel terbit setiap Senin selama empat minggu program.</p>
    </div>

    <div class="max-w-2xl space-y-3">
        @foreach ($rows as $row)
            @php
                $a = $row['article'];
                $read = $row['read'];
                [$label, $class] = match (true) {
                    ! $row['released'] => ['Belum terbit', 'pill-muted'],
                    $read?->completed_at !== null => ['Sudah dibaca', 'pill-done'],
                    ! $a->isReady() => ['Sedang disiapkan', 'pill-wait'],
                    default => ['Baru', 'pill-open'],
                };
            @endphp
            @if ($row['released'])
                <a href="{{ route('education.show', $a) }}" class="card flex items-center gap-4 transition hover:ring-primary/30">
            @else
                <div class="card-quiet flex items-center gap-4" aria-disabled="true">
            @endif
                <span @class(['flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl font-bold num', 'bg-primary text-white' => $read?->completed_at, 'bg-lavender text-brand' => ! $read?->completed_at])>
                    @if ($read?->completed_at)<x-icon name="check" class="h-5 w-5" />@else{{ $a->week }}@endif
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm muted">Minggu {{ $a->week }}</span>
                    <span @class(['block font-semibold', 'text-ink/50' => ! $row['released']])>{{ $a->title }}</span>
                    <span class="{{ $class }} mt-1 sm:hidden">{{ $label }}</span>
                    <span class="block text-sm muted">
                        @if ($row['released'])
                            {{ $a->read_estimate }} membaca
                        @elseif ($row['release_at'])
                            Terbit {{ $row['release_at']->translatedFormat('l, j F, H.i') }} WITA
                        @else
                            Jadwal terbit ditetapkan peneliti
                        @endif
                    </span>
                </span>
                <span class="{{ $class }} hidden shrink-0 sm:inline-flex">{{ $label }}</span>
            @if ($row['released'])</a>@else</div>@endif
        @endforeach
    </div>
@endsection
