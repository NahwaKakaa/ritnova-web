@extends('layouts.participant', ['title' => $session->title])

@php
    $quizDone = $progress->quiz_completed_at !== null;
    $mediaDone = $progress->media_completed_at !== null;
    $actionDone = $progress->action_completed_at !== null;
    $mediaLabel = config('ritnova.media_labels')[$session->media_type] ?? $session->media_type;
    $stages = [
        ['Materi', $mediaLabel, $mediaDone, '#materi'],
        ['Cek pemahaman', '2–3 pertanyaan singkat', $quizDone, '#cek'],
        ['Aksi', 'Satu target atau catatan', $actionDone, '#aksi'],
    ];
    $allDone = $mediaDone && $quizDone && $actionDone;
@endphp

@section('content')
    <a href="{{ route('learning.index') }}" class="btn-ghost btn-sm mb-4 -ml-3.5"><x-icon name="arrow-left" class="h-4 w-4" />Daftar sesi</a>

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="mb-1 font-semibold text-secondary num">Sesi {{ str_pad($session->number, 2, '0', STR_PAD_LEFT) }} · Minggu {{ $session->week }}</p>
            <h1 class="page-title">{{ $session->title }}</h1>
        </div>
        <p class="rounded-full bg-surface px-4 py-2 text-sm ring-1 ring-ink/5 num">
            Mulai {{ ($progress->started_at ?? $progress->first_open_at)->format('H.i') }} WITA ·
            aktif <span data-active-seconds="{{ $progress->active_seconds }}">{{ gmdate('i', $progress->active_seconds) }}m {{ gmdate('s', $progress->active_seconds) }}d</span>
        </p>
    </div>

    @if ($progress->completed_at)
        <div class="mb-6 flex items-center gap-3 rounded-[var(--radius-control)] bg-mint px-4 py-3 text-sm text-mint-deep"><x-icon name="check" class="h-4 w-4" />Selesai pada {{ $progress->completed_at->translatedFormat('d F, H.i') }} WITA. Kamu bisa membukanya lagi kapan saja.</div>
    @endif
    @error('complete') <div class="mb-6 flex items-center gap-3 rounded-[var(--radius-control)] bg-peach/70 px-4 py-3 text-sm"><x-icon name="alert" class="h-4 w-4" />{{ $message }}</div> @enderror

    <div class="grid gap-8 lg:grid-cols-[15rem_1fr]">
        {{-- Alur 3 tahap --}}
        <nav aria-label="Tahap sesi" class="lg:sticky lg:top-24 lg:self-start">
            <ol class="grid grid-cols-3 gap-2 lg:grid-cols-1 lg:gap-0">
                @foreach ($stages as $i => [$label, $hint, $done, $anchor])
                    <li class="relative lg:pb-6 lg:last:pb-0">
                        @if (! $loop->last)<span class="absolute top-10 left-5 hidden h-[calc(100%-2.5rem)] w-0.5 bg-lavender lg:block" aria-hidden="true"></span>@endif
                        <a href="{{ $anchor }}" class="flex flex-col items-center gap-2 rounded-2xl p-2 text-center lg:flex-row lg:items-start lg:text-left">
                            <span @class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-full font-bold num', 'bg-primary text-white' => $done, 'bg-surface text-brand ring-2 ring-lavender-deep' => ! $done])>
                                @if ($done) <x-icon name="check" class="h-4 w-4" /> @else {{ $i + 1 }} @endif
                            </span>
                            <span>
                                <span class="block text-sm font-semibold">{{ $label }}</span>
                                <span class="hidden text-xs muted lg:block">{{ $done ? 'Selesai' : $hint }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </nav>

        <div class="min-w-0 space-y-6">
            {{-- 1. Materi --}}
            <section id="materi" class="card scroll-mt-24 p-0">
                <div class="p-5 pb-4 sm:p-6 sm:pb-4">
                    <h2 class="mb-1 text-lg font-bold">Materi</h2>
                    @if ($session->objective)<p class="muted">{{ $session->objective }}</p>@endif
                </div>

                @php
                    $videoSubtitle = null;
                    $videoPoster = null;
                    if ($session->media_type === 'video' && $session->media_url && str_starts_with($session->media_url, '/media/sessions/')) {
                        $vtt = preg_replace('/(_720p)?\.mp4$/i', '.vtt', $session->media_url);
                        if ($vtt && is_file(public_path(ltrim($vtt, '/')))) {
                            $videoSubtitle = $vtt;
                        }
                        $thumb = preg_replace('/_ANIM_v\d+(_720p)?\.mp4$/i', '_THUMBNAIL.png', $session->media_url);
                        if ($thumb && is_file(public_path(ltrim($thumb, '/')))) {
                            $videoPoster = $thumb;
                        }
                    }
                @endphp
                <div class="px-5 sm:px-6"
                     data-session-media
                     data-type="{{ $session->media_type }}"
                     data-src="{{ $session->media_url }}"
                     @if ($videoSubtitle) data-subtitle="{{ $videoSubtitle }}" @endif
                     @if ($videoPoster) data-poster="{{ $videoPoster }}" @endif
                     data-track-url="{{ route('learning.media', $session) }}"
                     data-pct="{{ $progress->media_completion_pct }}"
                     data-min-seconds="{{ config('ritnova.infographic_min_seconds') }}"
                     data-trackable="{{ $decision->canStart() ? '1' : '0' }}">
                    @if (! $session->media_url)
                        <div class="flex aspect-video flex-col items-center justify-center gap-3 rounded-2xl bg-night text-center text-white/60">
                            <x-icon :name="['video' => 'play', 'infographic' => 'image', 'podcast' => 'headphones'][$session->media_type] ?? 'book'" class="h-10 w-10 text-[#EBE7FF]" />
                            <span class="text-sm">{{ $mediaLabel }} sedang disiapkan tim peneliti</span>
                        </div>
                    @elseif ($session->media_type === 'video')
                        <div class="aspect-video overflow-hidden rounded-2xl bg-night" data-player></div>
                    @elseif ($session->media_type === 'podcast')
                        <div class="panel-night p-5 sm:p-7">
                            <div class="mb-5 flex items-center justify-between gap-4">
                                <div class="flex min-w-0 items-center gap-4">
                                    <span class="flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-[#B6A5FA] ring-1 ring-white/15">
                                        <x-icon name="headphones" class="h-6 w-6" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold tracking-wider text-[#F5B38E] uppercase">Podcast · Sesi {{ str_pad($session->number, 2, '0', STR_PAD_LEFT) }}</p>
                                        <p class="truncate text-base font-bold text-white sm:text-lg">{{ $session->title }}</p>
                                        @if ($session->estimated_minutes)
                                            <p class="text-xs text-white/60">Estimasi {{ $session->estimated_minutes }} menit · dengarkan dengan santai</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="hidden items-end gap-1 sm:flex" aria-hidden="true">
                                    @foreach ([12, 22, 16, 28, 18, 24, 14] as $i => $h)
                                        <span class="w-1 rounded-full {{ $i % 2 === 0 ? 'bg-[#B6A5FA]/65' : 'bg-[#F5B38E]/65' }}" style="height: {{ $h }}px"></span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="rounded-2xl bg-white/8 p-4 ring-1 ring-white/12" data-podcast-ui>
                                <audio preload="metadata" src="{{ $session->media_url }}" data-player class="hidden"></audio>
                                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                                    <button type="button" data-pod-toggle aria-label="Putar podcast" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary text-white shadow-[0_6px_20px_-4px_rgb(132_116_229/0.7)] transition hover:bg-secondary focus-visible:outline-none">
                                        <svg data-pod-play viewBox="0 0 24 24" class="ml-0.5 h-5 w-5" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
                                        <svg data-pod-pause viewBox="0 0 24 24" class="hidden h-5 w-5" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                                    </button>
                                    <div class="min-w-0 flex-1">
                                        <input type="range" min="0" max="1000" value="0" step="1" data-pod-seek aria-label="Posisi audio" class="h-2 w-full cursor-pointer appearance-none rounded-full bg-white/15 accent-[#B6A5FA]">
                                        <div class="mt-2 flex items-center justify-between text-xs text-white/70 num">
                                            <span data-pod-current>00:00</span>
                                            <span data-pod-duration>--:--</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" data-pod-back="-15" aria-label="Mundur 15 detik" class="flex h-10 items-center justify-center rounded-xl bg-white/10 px-2.5 text-xs font-semibold text-white/85 transition hover:bg-white/20">-15d</button>
                                        <button type="button" data-pod-rate aria-label="Kecepatan putar" class="flex h-10 min-w-11 items-center justify-center rounded-xl bg-white/10 px-2.5 text-xs font-semibold text-[#F5B38E] transition hover:bg-white/20 num">1x</button>
                                        <button type="button" data-pod-mute aria-label="Bisukan suara" class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white/85 transition hover:bg-white/20">
                                            <svg data-pod-vol-on viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4z"/><path d="M15.5 8.5a5 5 0 0 1 0 7M18.5 5.5a9 9 0 0 1 0 13"/></svg>
                                            <svg data-pod-vol-off viewBox="0 0 24 24" class="hidden h-4 w-4 text-[#F5B38E]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4z"/><path d="m22 9-6 6M16 9l6 6"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        @php $panels = $session->panelUrls(); @endphp
                        @if (count($panels) > 1)
                            <div class="space-y-3" data-infographic-carousel data-player>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="pill-open num" data-carousel-status>Panel 1 / {{ count($panels) }}</span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="btn-secondary btn-sm min-h-11 px-3.5" data-carousel-prev aria-label="Panel sebelumnya" disabled>
                                            <x-icon name="arrow-left" class="h-4 w-4" /> Sebelumnya
                                        </button>
                                        <button type="button" class="btn-primary btn-sm min-h-11 px-3.5" data-carousel-next aria-label="Panel berikutnya">
                                            Lanjut <x-icon name="arrow-right" class="h-4 w-4" />
                                        </button>
                                    </div>
                                </div>
                                <div class="flex snap-x snap-mandatory overflow-x-auto scroll-smooth rounded-2xl bg-night" data-carousel-track tabindex="0" role="region" aria-label="Carousel infografis {{ $session->title }}">
                                    @foreach ($panels as $i => $panelUrl)
                                        <div class="flex w-full shrink-0 snap-center items-center justify-center p-2 sm:p-4" data-carousel-slide="{{ $i }}">
                                            <img class="max-h-[78vh] w-auto rounded-xl object-contain" src="{{ $panelUrl }}" alt="{{ ($session->media_alt_text ?? $session->title).' — Panel '.($i + 1).' dari '.count($panels) }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                                        </div>
                                    @endforeach
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-1.5" role="tablist" aria-label="Pilih panel">
                                        @foreach ($panels as $i => $panelUrl)
                                            <button type="button" data-carousel-dot="{{ $i }}" aria-label="Buka panel {{ $i + 1 }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" @class(['h-2.5 rounded-full transition-all', 'w-7 bg-primary' => $i === 0, 'w-2.5 bg-ink/20 hover:bg-ink/40' => $i !== 0])></button>
                                        @endforeach
                                    </div>
                                    <p class="text-xs muted">Geser kiri/kanan atau tekan Lanjut untuk melihat semua panel.</p>
                                </div>
                            </div>
                        @else
                            <img class="w-full rounded-2xl" src="{{ $panels[0] ?? $session->media_url }}" alt="{{ $session->media_alt_text ?? $session->title }}" data-player>
                            <div data-infographic-end class="h-1"></div>
                        @endif
                    @endif
                </div>

                <div class="flex items-center gap-3 px-5 pt-4 text-sm sm:px-6">
                    <div class="track flex-1"><span class="transition-all" data-media-bar style="width: {{ round($progress->media_completion_pct * 100) }}%"></span></div>
                    <span class="w-10 text-right font-semibold num" data-media-label>{{ round($progress->media_completion_pct * 100) }}%</span>
                </div>

                <div class="space-y-3 p-5 sm:p-6">
                    @if ($session->key_message)
                        <div class="rounded-2xl bg-sky/40 p-4"><p class="mb-1 text-sm font-semibold">Pesan kunci</p><p>{{ $session->key_message }}</p></div>
                    @endif
                    @if ($session->transcript)
                        <details class="group rounded-2xl bg-canvas p-4 text-sm">
                            <summary class="flex cursor-pointer list-none items-center justify-between font-semibold">{{ $session->media_type === 'video' ? 'Subtitle dan transkrip' : 'Transkrip' }}<x-icon name="plus" class="h-4 w-4 transition group-open:rotate-45" /></summary>
                            <div class="mt-3 leading-relaxed whitespace-pre-line">{{ $session->transcript }}</div>
                        </details>
                    @endif
                </div>
            </section>

            {{-- 2. Cek pemahaman --}}
            <section id="cek" class="card scroll-mt-24 sm:p-6">
                <h2 class="mb-4 text-lg font-bold">Cek pemahaman</h2>
                @if ($progress->quiz_completed_at)
                    <p class="flex items-center gap-2 text-mint-deep"><x-icon name="check" class="h-4 w-4" />Jawabanmu sudah tersimpan.</p>
                @elseif ($session->quizItems->isEmpty())
                    <p class="muted">Pertanyaan untuk sesi ini sedang disiapkan tim peneliti. Sesi bisa diselesaikan setelah pertanyaannya tersedia dan dijawab.</p>
                @else
                    <form method="POST" action="{{ route('learning.quiz', $session) }}" class="space-y-6">
                        @csrf
                        @foreach ($session->quizItems as $item)
                            <fieldset>
                                <legend class="mb-3 font-medium">{{ $item->question }}</legend>
                                <div class="grid gap-2">
                                    @foreach ($item->options as $i => $option)
                                        <label class="choice"><input type="radio" name="answers[{{ $item->id }}]" value="{{ $i }}" class="h-4 w-4 accent-primary" required>{{ $option }}</label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                        <button type="submit" class="btn-secondary" @disabled(! $decision->canStart())>Simpan jawaban</button>
                    </form>
                @endif
            </section>

            {{-- 3. Aksi --}}
            <section id="aksi" class="card scroll-mt-24 sm:p-6">
                <h2 class="mb-2 text-lg font-bold">Aksi</h2>
                <p class="mb-4 text-[17px]">{{ $session->action_prompt }}</p>
                @if ($progress->action_completed_at)
                    <blockquote class="rounded-2xl border-l-4 border-primary bg-lavender/60 p-4">{{ $progress->action_response }}</blockquote>
                @else
                    <form method="POST" action="{{ route('learning.action', $session) }}" class="space-y-3">
                        @csrf
                        <label for="action_response" class="sr-only">Aksi atau catatanmu</label>
                        <textarea id="action_response" name="action_response" rows="3" class="input" placeholder="Tulis aksi atau catatanmu" required></textarea>
                        <button type="submit" class="btn-secondary" @disabled(! $decision->canStart())>Simpan aksi</button>
                    </form>
                @endif
            </section>

            @if (! $progress->completed_at)
                <form method="POST" action="{{ route('learning.complete', $session) }}" class="sticky bottom-24 z-10 md:bottom-4" data-sticky-complete>
                    @csrf
                    <div class="flex flex-col items-center gap-3 rounded-[var(--radius-card)] bg-surface/95 p-4 shadow-[var(--shadow-lift)] ring-1 ring-ink/5 backdrop-blur sm:flex-row sm:justify-between">
                        <p class="text-sm muted">{{ $allDone ? 'Semua tahap terpenuhi.' : 'Selesaikan ketiga tahap untuk menutup sesi.' }}</p>
                        <button type="submit" @class(['w-full sm:w-auto', 'btn-primary' => $allDone, 'btn-secondary' => ! $allDone])>Selesaikan sesi</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
