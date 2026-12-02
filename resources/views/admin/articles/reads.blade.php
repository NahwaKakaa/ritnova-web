@extends('layouts.admin', ['title' => 'Keterbacaan artikel'])

@section('content')
    <a href="{{ route('admin.articles.index') }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline"><x-icon name="arrow-left" class="h-4 w-4" />Artikel pembanding</a>
    <div class="mb-7">
        @include('admin.partials.page-head', ['heading' => 'Keterbacaan artikel', 'sub' => 'Kelompok pembanding'.($cohort ? ' · '.$cohort->name : '').'. Durasi = waktu halaman artikel aktif terbuka di layar peserta.'])
    </div>

    <section class="card mb-6 overflow-hidden p-0">
        <div class="px-5 pt-5 pb-3"><h2 class="font-bold">Status per peserta</h2></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Peserta</th>@foreach ($articles as $a)<th>Minggu {{ $a->week }}</th>@endforeach</tr></thead>
                <tbody>
                    @forelse ($participants as $u)
                        <tr>
                            <td><a href="{{ route('admin.participants.show', $u) }}" class="font-semibold text-brand hover:underline">{{ $u->username }}</a></td>
                            @foreach ($articles as $a)
                                @php($r = $grid[$u->id][$a->id] ?? null)
                                <td class="whitespace-nowrap text-sm">
                                    @if ($r?->completed_at)
                                        <span class="pill-done">Selesai</span> <span class="muted num">{{ $r->durationLabel() }}</span>
                                    @elseif ($r)
                                        <span class="pill-open">Dibuka</span> <span class="muted num">{{ $r->durationLabel() }}</span>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ $articles->count() + 1 }}" class="py-8 text-center muted">Belum ada peserta kelompok pembanding di kohort ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card overflow-hidden p-0">
        <div class="px-5 pt-5 pb-3"><h2 class="font-bold">Log akses</h2><p class="text-sm muted">Terbaru di atas.</p></div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Peserta</th><th>Artikel</th><th>Versi dibuka</th><th>Pertama dibuka</th><th>Terakhir dibuka</th><th class="text-right">Dibuka</th><th class="text-right">Durasi</th><th>Selesai</th></tr></thead>
                <tbody>
                    @forelse ($log as $r)
                        <tr>
                            <td class="font-semibold">{{ $usernames[$r->user_id] ?? '—' }}</td>
                            <td>Minggu {{ $r->article?->week }}</td>
                            <td class="num">{{ $r->version_opened }}</td>
                            <td class="whitespace-nowrap num">{{ $r->first_opened_at->translatedFormat('j M, H.i') }}</td>
                            <td class="whitespace-nowrap num">{{ $r->last_opened_at->translatedFormat('j M, H.i') }}</td>
                            <td class="text-right num">{{ $r->open_count }}×</td>
                            <td class="text-right num">{{ $r->durationLabel() }}</td>
                            <td class="whitespace-nowrap num">{{ $r->completed_at ? $r->completed_at->translatedFormat('j M, H.i').' (v'.$r->completed_version.')' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-8 text-center muted">Belum ada akses artikel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
