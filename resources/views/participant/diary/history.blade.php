@extends('layouts.participant', ['title' => 'Catatan Tidur'])

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="page-title">Catatan Tidur</h1>
            <p class="mt-2 muted">Isi setiap pagi untuk tidur semalam. Data ini dipakai tim peneliti.</p>
        </div>
        <a href="{{ route('diary.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" />Catat tidur</a>
    </div>

    @if ($issues->isNotEmpty())
        @php($first = $issues->first())
        <section class="mb-6 flex flex-col gap-4 rounded-[var(--radius-card)] bg-peach/45 p-5 sm:flex-row sm:items-center sm:justify-between">
            <ul class="space-y-1 text-[15px]">
                @foreach ($issues as $issue)
                    <li><b>{{ $issue['day']->translatedFormat('l, j M') }}:</b> {{ $issue['missing'] }}</li>
                @endforeach
            </ul>
            <a href="{{ $first['diary'] ? route('diary.edit', $first['diary']) : route('diary.create', ['date' => $first['day']->toDateString()]) }}" class="btn-primary shrink-0">Lengkapi catatan</a>
        </section>
    @endif

    <section class="card overflow-hidden p-0">
        <div class="px-5 pt-5 pb-3">
            <h2 class="font-bold">Riwayat pencatatan</h2>
            <p class="text-sm muted">Lima minggu terakhir, terbaru di atas.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Tanggal</th><th>Jenis hari</th><th class="text-right">Berbaring</th><th class="text-right">Mulai tertidur</th><th class="text-right">Bangun</th><th>Alarm</th><th></th></tr></thead>
                <tbody>
                    @forelse ($diaries as $d)
                        <tr>
                            <td class="whitespace-nowrap">{{ $d->diary_date->translatedFormat('D, j M') }}</td>
                            <td>{{ $d->day_type === 'free_day' ? 'Tidak ada kewajiban' : ($d->day_type === 'workday' ? 'Ada kewajiban' : '—') }}</td>
                            <td class="text-right num">{{ $d->bed_at?->format('H.i') ?? '—' }}</td>
                            <td class="text-right num">{{ $d->sleep_onset?->format('H.i') ?? '—' }}</td>
                            <td class="text-right num">{{ $d->sleep_offset?->format('H.i') ?? '—' }}</td>
                            <td>{{ $d->used_alarm === null ? '—' : ($d->used_alarm ? 'Ya' : 'Tidak') }}</td>
                            <td class="text-right"><a href="{{ route('diary.edit', $d) }}" class="font-semibold text-brand hover:underline">Ubah</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center muted">Belum ada catatan tidur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
