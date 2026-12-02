@extends('layouts.admin', ['title' => 'Artikel pembanding'])

@section('content')
    <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        @include('admin.partials.page-head', ['heading' => 'Artikel kelompok pembanding', 'sub' => 'Edukasi kesehatan tidur standar: empat artikel teks, satu terbit setiap Senin. Hanya kelompok pembanding yang dapat membukanya. Setiap perubahan isi menaikkan versi.'])
        <a href="{{ route('admin.articles.reads') }}" class="btn-secondary btn-sm shrink-0"><x-icon name="activity" class="h-4 w-4" />Keterbacaan</a>
    </div>

    <section class="card mb-6 divide-y divide-ink/5 p-0">
        @foreach ($articles as $a)
            @php
                $rows = $reads->get($a->id, collect());
                $done = $rows->whereNotNull('completed_at')->count();
                $at = $cohort ? $a->releaseAtFor($cohort) : null;
                [$label, $class] = match (true) {
                    ! $a->isReady() => ['Isi belum ada', 'pill-warn'],
                    $at && $at->isPast() => ['Terbit', 'pill-done'],
                    default => ['Terjadwal', 'pill-wait'],
                };
            @endphp
            <a href="{{ route('admin.articles.edit', $a) }}" class="flex flex-col gap-3 px-5 py-4 transition hover:bg-lavender/40 sm:flex-row sm:items-center">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-lavender font-bold text-brand num">{{ $a->week }}</span>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">{{ $a->title }}</p>
                    <p class="flex flex-wrap gap-x-3 text-sm muted">
                        <span>Minggu {{ $a->week }}</span>
                        <span>versi {{ $a->version }}</span>
                        <span>{{ $a->read_estimate }}</span>
                        @if ($at)<span class="num">rilis {{ $at->translatedFormat('D j M, H.i') }}</span>@endif
                        @if ($cohort)<span class="num">dibaca {{ $done }}/{{ $participants }}</span>@endif
                    </p>
                </div>
                <span class="{{ $class }} self-start sm:self-center">{{ $label }}</span>
            </a>
        @endforeach
    </section>

    @if ($cohort)
        <section class="card">
            <h2 class="mb-1 font-bold">Jadwal rilis · {{ $cohort->name }}</h2>
            <p class="mb-5 text-sm muted">Standar: Senin minggu ke-n program pukul {{ \App\Models\ComparisonArticle::RELEASE_TIME }} WITA. Kosongkan untuk kembali ke jadwal standar.</p>
            <form method="POST" action="{{ route('admin.articles.schedule') }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($articles as $a)
                        @php($value = ($overrides[$a->id] ?? null) ? \Illuminate\Support\Carbon::parse($overrides[$a->id]) : $a->defaultReleaseAt($cohort))
                        <div>
                            <label class="label" for="release-{{ $a->id }}">Minggu {{ $a->week }}@if ($overrides[$a->id] ?? null) <span class="pill-open ml-1">diubah</span>@endif</label>
                            <input class="input num" type="datetime-local" id="release-{{ $a->id }}" name="release[{{ $a->id }}]" value="{{ $value?->format('Y-m-d\TH:i') }}" @disabled(! $canManage)>
                        </div>
                    @endforeach
                </div>
                @if ($canManage)
                    <button class="btn-primary btn-sm">Simpan jadwal</button>
                @else
                    <p class="text-sm muted">Hanya admin yang dapat mengubah jadwal.</p>
                @endif
            </form>
        </section>
    @endif
@endsection
