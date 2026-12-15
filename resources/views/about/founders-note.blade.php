@extends('layouts.base', ['title' => 'Catatan Founder — '.$content['about_note_title']])

@section('body')
    <div class="mx-auto max-w-6xl px-3 pt-3 sm:px-5 sm:pt-5">
        <header class="panel-night px-6 py-4 sm:px-10">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('landing') }}" class="rounded-lg focus-visible:outline-none" aria-label="Beranda RITNOVA">
                    <x-logo light />
                </a>
                <nav class="hidden items-center gap-1 text-sm md:flex" aria-label="Navigasi utama">
                    <a href="{{ route('landing') }}#cara-kerja" class="rounded-full px-3.5 py-2 text-white/70 transition hover:bg-white/10 hover:text-white">Program</a>
                    <a href="{{ route('landing') }}#fitur" class="rounded-full px-3.5 py-2 text-white/70 transition hover:bg-white/10 hover:text-white">Fitur</a>
                    <a href="{{ route('about') }}" class="rounded-full bg-white/15 px-3.5 py-2 font-semibold text-white">Tentang</a>
                    <a href="{{ route('landing') }}#faq" class="rounded-full px-3.5 py-2 text-white/70 transition hover:bg-white/10 hover:text-white">FAQ</a>
                </nav>
                <div class="flex items-center gap-2">
                    <x-theme-switch on-night />
                    <a href="{{ route('login') }}" class="btn-on-night btn-sm">Masuk</a>
                </div>
            </div>
        </header>
    </div>

    <main class="mx-auto max-w-6xl px-3 py-8 sm:px-5 sm:py-12">
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-sm muted">
            <a href="{{ route('landing') }}" class="hover:text-brand">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('about') }}" class="hover:text-brand">Tentang</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-ink" aria-current="page">Catatan Founder</span>
        </nav>

        <article>
            <header class="mb-8 border-b border-ink/10 pb-8">
                <p class="eyebrow mb-3 tracking-wider uppercase">Founder’s Note</p>
                <h1 class="mb-3 text-3xl leading-[1.12] font-bold sm:text-4xl">{{ $content['about_note_title'] }}</h1>
                <p class="text-lg italic muted">{{ $content['about_note_subtitle'] }}</p>
            </header>

            <div class="grid items-start gap-8 md:grid-cols-[20rem_1fr] lg:grid-cols-[22rem_1fr] lg:gap-12">
                @if (! empty($notePhotoUrl))
                    <figure class="md:sticky md:top-8">
                        <div class="overflow-hidden rounded-[var(--radius-card)] bg-surface ring-1 ring-ink/5 shadow-[var(--shadow-card)]">
                            <img src="{{ $notePhotoUrl }}" alt="{{ $founderName }}, penggagas RITNOVA" class="w-full object-cover">
                        </div>
                        <figcaption class="mt-2.5 text-xs muted">{{ preg_replace('/,\s*S\.K\.M\.$/', '', $founderName) }} — Founder &amp; Research Initiator of RITNOVA</figcaption>
                    </figure>
                @endif

                <div>
                    <div class="space-y-6 text-justify text-base leading-[1.75] text-ink/90 sm:text-[18px]">
                        @foreach ($noteParagraphs as $p)
                            <p>{!! str_replace('social jetlag', '<i>social jetlag</i>', e($p)) !!}</p>
                        @endforeach
                    </div>

                    <footer class="mt-12 border-t border-ink/10 pt-8">
                        <p class="text-base font-bold text-ink">{{ preg_replace('/,\s*S\.K\.M\.$/', '', $founderName) }}</p>
                        <p class="text-sm italic muted">Founder &amp; Research Initiator of RITNOVA</p>
                    </footer>

                    <div class="mt-10 flex flex-wrap items-center gap-3">
                        <a href="{{ route('about') }}" class="btn-secondary min-h-11 px-5 py-3">
                            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke Tentang RITNOVA
                        </a>
                        <a href="{{ route('landing') }}" class="btn-ghost min-h-11 px-5 py-3">Beranda</a>
                    </div>
                </div>
            </div>
        </article>
    </main>

    <footer class="border-t border-ink/5 py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 text-xs muted sm:flex-row">
            <x-logo class="scale-90" />
            <nav class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2" aria-label="Navigasi footer">
                <a href="{{ route('landing') }}" class="hover:text-brand">Beranda</a>
                <a href="{{ route('landing') }}#cara-kerja" class="hover:text-brand">Program</a>
                <a href="{{ route('about') }}" class="font-semibold text-brand">Tentang</a>
                <a href="{{ route('landing') }}#faq" class="hover:text-brand">FAQ</a>
                <a href="{{ route('landing') }}#privasi" class="hover:text-brand">Privasi</a>
            </nav>
            <p class="text-center sm:text-right">Program edukasi, bukan layanan diagnosis.</p>
        </div>
    </footer>
@endsection
