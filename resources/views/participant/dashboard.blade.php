@extends('layouts.participant', ['title' => 'Beranda'])

@php
    $main = $tasks->first();
    $others = $tasks->slice(1);
    $sjl = $rhythm['result'] ?? null;
@endphp

@section('content')
    {{-- Panel malam: satu aksi utama + ritme --}}
    <section class="panel-night mb-6 grid gap-8 p-6 sm:p-8 md:grid-cols-[1.25fr_0.75fr] md:items-center md:p-10">
        <div class="relative z-10">
            <div class="mb-4 flex flex-wrap items-center gap-x-3 gap-y-1 text-white/60">
                <span>{{ \App\Support\Daypart::greeting() }}, {{ $user->username }}.</span>
                @if ($week)<span>Minggu ke-{{ $week }} dari 4.</span>@endif
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-0.5 text-xs text-white/80 num"><x-icon name="clock" class="h-3.5 w-3.5" /><span data-clock>{{ now()->format('H.i') }}</span> WITA</span>
            </div>
            @if ($main)
                <h1 class="mb-3 text-[30px] leading-tight font-bold sm:text-4xl">{{ $main['label'] }}</h1>
                <p class="mb-7 max-w-md text-white/65">{{ $main['hint'] ?? '' }}</p>
                <a href="{{ $main['route'] }}" class="btn-on-night px-6 py-3.5 text-[15px]">{{ $main['cta'] }}</a>
            @elseif ($allDone)
                <h1 class="mb-3 text-[30px] leading-tight font-bold sm:text-4xl">Terima kasih!</h1>
                <p class="max-w-md text-white/65">Kamu sudah menyelesaikan seluruh rangkaian pengukuran RITNOVA.</p>
            @elseif ($waitingGroup && $baselineDone)
                <h1 class="mb-3 text-[30px] leading-tight font-bold sm:text-4xl">Pemetaan Ritme Awal telah selesai</h1>
                <p class="max-w-md text-white/65">Terima kasih sudah menyelesaikan tahap persiapan. Status: menunggu program dimulai. Kami akan memberi tahu saat program siap.</p>
            @else
                <h1 class="mb-3 text-[30px] leading-tight font-bold sm:text-4xl">Semua beres untuk hari ini</h1>
                <p class="max-w-md text-white/65">Catatan dan kuesioner hari ini sudah lengkap. Sampai jumpa besok pagi.</p>
            @endif
            @if ($main && $waitingGroup && $baselineDone)
                <p class="mt-6 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs text-white/80">Status: menunggu program dimulai</p>
            @endif

            @if ($others->isNotEmpty())
                <div class="mt-8 border-t border-white/10 pt-5">
                    <p class="mb-3 text-sm text-white/50">Berikutnya</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($others as $task)
                            <a href="{{ $task['route'] }}" class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm hover:bg-white/20">{{ $task['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="relative z-10 mx-auto w-full max-w-[17rem]">
            @if ($rhythm && ($rhythm['work'] || $rhythm['free']))
                <x-rhythm-dial theme="night" now :work="$rhythm['work']" :free="$rhythm['free']" :value="$sjl?->sjlLabel()" :caption="$sjl?->isSufficient() ? 'SJL 7 hari terakhir' : 'data belum cukup'" />
            @elseif ($rhythm)
                <x-rhythm-dial theme="night" now value="–" caption="isi diary untuk melihat ritmemu" />
            @else
                {{-- Tanpa umpan balik SJL: progres catatan fase pengukuran, atau kelengkapan 7 malam terakhir --}}
                <div class="rounded-[var(--radius-card)] bg-white/5 p-5">
                    @if ($diaryProgress)
                        <p class="mb-1 text-sm text-white/60">Pencatatan tidur {{ config('ritnova.participant_phase_labels')[$diaryPhase] ?? $diaryPhase }}</p>
                        <p class="mb-4 text-lg font-bold num">{{ $diaryProgress['done'] }} dari {{ $diaryProgress['target'] }} malam selesai</p>
                        <div class="grid grid-cols-7 gap-1.5 text-center text-[11px]">
                            @foreach ($diaryProgress['days'] as $day)
                                <div>
                                    <span @class(['mb-1.5 flex h-9 items-center justify-center rounded-xl', 'bg-lavender text-brand' => $day['filled'], 'bg-white/10' => ! $day['filled']])>
                                        @if ($day['filled']) <x-icon name="check" class="h-4 w-4" /> @endif
                                    </span>
                                    <span class="text-white/50 num">{{ $day['n'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mb-4 text-sm text-white/60">Catatan 7 malam terakhir</p>
                        <div class="grid grid-cols-7 gap-1.5 text-center text-[11px]">
                            @foreach (range(7, 1) as $ago)
                                @php($d = now()->subDays($ago))
                                @php($entry = $weekDiaries->get($d->toDateString()))
                                <div>
                                    <span @class(['mb-1.5 flex h-9 items-center justify-center rounded-xl', 'bg-lavender text-brand' => $entry?->status === 'complete', 'bg-peach-deep/40' => $entry && $entry->status !== 'complete', 'bg-white/10' => ! $entry])>
                                        @if ($entry?->status === 'complete') <x-icon name="check" class="h-4 w-4" /> @endif
                                    </span>
                                    <span class="text-white/50">{{ $d->translatedFormat('D') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    @foreach ($notifications as $n)
        <a href="{{ $n->data['url'] ?? route('notifications.index') }}" class="mb-3 flex items-center gap-3 rounded-[var(--radius-control)] bg-sky/45 px-4 py-3 text-sm hover:bg-sky/70">
            <x-icon name="bell" class="h-4 w-4 text-brand" />{{ $n->data['message'] }}
        </a>
    @endforeach

    {{-- Ringkasan --}}
    <dl @class(["mb-8 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-card)] bg-ink/5 ring-1 ring-ink/5", "md:grid-cols-4" => $user->isIntervention(), "md:grid-cols-3" => ! $user->isIntervention()])>
        @if ($user->isIntervention())
            <div class="bg-surface p-5"><dt class="mb-1 text-sm muted">Sesi selesai</dt><dd class="text-[28px] font-bold num">{{ $completedCount }}<span class="text-base font-medium text-ink/40">/12</span></dd></div>
        @endif
        <div class="bg-surface p-5"><dt class="mb-1 text-sm muted">Diary lengkap</dt><dd class="text-[28px] font-bold num">{{ $validNights }}<span class="text-base font-medium text-ink/40"> malam</span></dd></div>
        @if ($user->isComparison())
            <div class="bg-surface p-5"><dt class="mb-1 text-sm muted">Artikel dibaca</dt><dd class="text-[28px] font-bold num">{{ $education->filter(fn ($r) => $r['read']?->completed_at)->count() }}<span class="text-base font-medium text-ink/40">/{{ $education->count() }}</span></dd></div>
        @endif
        @if ($user->isIntervention())
            <div class="bg-surface p-5"><dt class="mb-1 text-sm muted">Target aktif</dt><dd class="text-[28px] font-bold num">{{ $activeGoal ? 1 : 0 }}</dd></div>
        @endif
        <div @class(["bg-surface p-5", "col-span-2 md:col-span-1" => ! $user->isIntervention()])>
            <dt class="mb-2 text-sm muted">Pengukuran</dt>
            <dd class="flex flex-wrap gap-1.5">
                @foreach ($phases as $phase => $state)
                    <span @class(['pill', 'bg-mint text-mint-deep' => $state === 'done', 'bg-lavender text-brand' => in_array($state, ['open', 'no_instrument']), 'bg-ink/5 text-ink/45' => in_array($state, ['scheduled', 'closed'])])>{{ config('ritnova.participant_phase_labels')[$phase] ?? $phase }}@if ($state === 'done')<x-icon name="check" class="h-3 w-3" />@endif</span>
                @endforeach
            </dd>
        </div>
    </dl>

    <div class="grid gap-6 lg:grid-cols-[1.3fr_1fr] [&>*]:min-w-0">
        @if ($user->isIntervention())
            <section class="card p-0">
                <div class="flex items-center justify-between gap-3 px-5 pt-5 pb-3">
                    <h2 class="text-lg font-bold">{{ $week ? 'Minggu '.$week.': '.config('ritnova.weeks')[$week] : 'Sesi belajar' }}</h2>
                    <a href="{{ route('learning.index') }}" class="btn-ghost btn-sm shrink-0 whitespace-nowrap">Semua sesi</a>
                </div>
                @forelse ($weekSessions as $row)
                    @php($d = $row['decision'])
                    <a href="{{ $d->canStart() || $d->status->value === 'completed' ? route('learning.show', $row['session']) : route('learning.index') }}" class="flex items-center gap-4 border-t border-ink/5 px-5 py-4 hover:bg-canvas">
                        <span @class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold num', 'bg-primary text-white' => $d->status->value === 'completed', 'bg-lavender text-brand' => $d->status->value !== 'completed'])>
                            @if ($d->status->value === 'completed') <x-icon name="check" class="h-4 w-4" /> @else {{ str_pad($row['session']->number, 2, '0', STR_PAD_LEFT) }} @endif
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-semibold">{{ $row['session']->title }}</span>
                            <span class="text-sm muted">{{ config('ritnova.media_labels')[$row['session']->media_type] ?? '' }}</span>
                            <span class="mt-1.5 block sm:hidden">@include('participant.learning.partials.status-badge', ['row' => $row])</span>
                        </span>
                        <span class="hidden sm:block">@include('participant.learning.partials.status-badge', ['row' => $row])</span>
                    </a>
                @empty
                    <p class="border-t border-ink/5 px-5 py-6 text-sm muted">
                        @if ($upcoming)
                            Sesi pertama dibuka {{ $upcoming['schedule']->release_at->translatedFormat('l, d F, H.i') }} WITA.
                        @else
                            Jadwal sesi belum tersedia.
                        @endif
                    </p>
                @endforelse
            </section>
        @endif

        @if (! $user->isIntervention())
            <div class="space-y-6">
                @if ($user->isComparison())
                    <section class="card p-0">
                        <div class="flex items-center justify-between gap-3 px-5 pt-5 pb-3">
                            <h2 class="text-lg font-bold">Edukasi Kesehatan Tidur</h2>
                            <a href="{{ route('education.index') }}" class="btn-ghost btn-sm shrink-0 whitespace-nowrap">Semua artikel</a>
                        </div>
                        @foreach ($education as $row)
                            <a href="{{ $row['released'] ? route('education.show', $row['article']) : route('education.index') }}" class="flex items-center gap-4 border-t border-ink/5 px-5 py-4 hover:bg-canvas">
                                <span @class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold num', 'bg-primary text-white' => $row['read']?->completed_at, 'bg-lavender text-brand' => ! $row['read']?->completed_at])>
                                    @if ($row['read']?->completed_at)<x-icon name="check" class="h-4 w-4" />@else{{ $row['article']->week }}@endif
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span @class(['block truncate font-semibold', 'text-ink/45' => ! $row['released']])>{{ $row['article']->title }}</span>
                                    <span class="text-sm muted">{{ $row['released'] ? 'Minggu '.$row['article']->week : ($row['release_at'] ? 'Terbit '.$row['release_at']->translatedFormat('D, j M') : 'Belum dijadwalkan') }}</span>
                                </span>
                            </a>
                        @endforeach
                    </section>
                @endif

                <section class="card">
                    <h2 class="mb-4 font-bold">Informasi penelitian</h2>
                    <dl class="mb-4 grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="muted">Kode peserta</dt><dd class="font-semibold num">{{ $user->username }}</dd></div>
                        <div><dt class="muted">Kelas</dt><dd class="font-semibold">{{ $user->profile?->class_group ?? '—' }}</dd></div>
                    </dl>
                    @if ($studyInfo['study_title'] ?? null)<p class="font-semibold">{{ $studyInfo['study_title'] }}</p>@endif
                    @if ($studyInfo['study_summary'] ?? null)
                        <p class="mt-1 text-sm whitespace-pre-line text-ink/70">{{ $studyInfo['study_summary'] }}</p>
                    @else
                        <p class="text-sm text-ink/70">Penelitian kesehatan tidur mahasiswa baru. Ikuti jadwal pengukuran dan isi catatan tidur setiap pagi.</p>
                    @endif
                    <a href="{{ route('help') }}" class="btn-ghost btn-sm mt-3 -ml-3.5">Bantuan dan informasi</a>
                </section>
            </div>
        @endif

        <div class="space-y-6">
            @if ($user->isIntervention())
                <section class="panel-lavender">
                    <div class="mb-3 flex items-center gap-2 text-brand"><x-icon name="target" /><h2 class="font-bold">Target minggu ini</h2></div>
                    @if ($activeGoal)
                        <p class="mb-2 text-lg leading-snug font-semibold">{{ $activeGoal->target }}</p>
                        @if ($activeGoal->if_then_plan)<p class="text-sm text-ink/65">{{ $activeGoal->if_then_plan }}</p>@endif
                        <a href="{{ route('goals.index') }}" class="btn-ghost btn-sm mt-4 -ml-3.5">Kelola target</a>
                    @else
                        <p class="mb-4 text-ink/70">Ubah yang kamu pelajari menjadi satu kebiasaan kecil.</p>
                        <a href="{{ route('goals.index') }}" class="btn-primary btn-sm">Buat target</a>
                    @endif
                </section>
            @endif

            <section class="card">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-bold">Jadwal pengukuran</h2>
                    <a href="{{ route('assessments.index') }}" class="btn-ghost btn-sm -mr-3">Buka</a>
                </div>
                <ol class="relative space-y-4 border-l-2 border-lavender pl-5">
                    @foreach (config('ritnova.participant_phase_labels') as $phase => $label)
                        @php($w = $windows->get($phase))
                        @php($state = $phases[$phase])
                        <li class="relative">
                            <span @class(['absolute top-1 -left-[27px] h-3 w-3 rounded-full ring-4 ring-surface', 'bg-mint-deep' => $state === 'done', 'bg-primary' => in_array($state, ['open', 'no_instrument']), 'bg-lavender-deep' => in_array($state, ['scheduled', 'closed'])])></span>
                            <p class="font-semibold">{{ $label }}</p>
                            <p class="text-sm muted num">{{ $w ? $w->opens_at->translatedFormat('d M').' – '.$w->closes_at?->translatedFormat('d M') : 'Jadwal ditetapkan peneliti' }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>
@endsection
