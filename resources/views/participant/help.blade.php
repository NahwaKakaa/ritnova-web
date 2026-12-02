@extends('layouts.participant', ['title' => 'Bantuan'])

@php
    $intervention = auth()->user()->isIntervention();
    $sections = array_values(array_filter([
        ['help', 'Pertanyaan umum', array_values(array_filter([
            $intervention ? ['Mengapa data belum cukup untuk SJL?', 'SJL membutuhkan catatan hari kuliah dan hari bebas. Lengkapi minimal '.config('ritnova.sjl.min_workdays').' malam hari kuliah dan '.config('ritnova.sjl.min_free_days').' malam hari bebas. Tidak ada data tidak sama dengan SJL nol.'] : null,
            $intervention ? ['Kenapa sesi belum bisa dibuka?', 'Sesi dibuka bersamaan untuk semua peserta setiap Senin, Rabu, dan Jumat pukul 19.00 WITA, dan dikerjakan berurutan.'] : null,
            auth()->user()->isComparison() ? ['Kapan artikel edukasi terbit?', 'Satu artikel terbit setiap Senin pukul 19.00 WITA selama empat minggu program. Setelah selesai membaca, tekan "Tandai Sudah Dibaca".'] : null,
            ['Kapan kuesioner bisa diisi?', 'Kuesioner hanya bisa diisi saat jendela pengukurannya terbuka. Tanggalnya terlihat di menu Pengukuran dan di Beranda.'],
            ['Saya salah mengisi catatan tidur.', 'Buka '.($intervention ? 'Sleep Tracker' : 'Catatan Tidur').', pilih tanggalnya, lalu ubah. Riwayat perubahan tetap disimpan.'],
        ]))],
        ['pencil', 'Panduan pengisian', [
            ['Waktu berbaring atau mulai tidur?', '"Mulai berbaring" adalah jam kamu berbaring atau bersiap tidur. "Mulai tertidur" adalah perkiraan jam kamu benar-benar terlelap.'],
            ['Ada kewajiban atau tidak ada?', 'Pilih berdasarkan hari setelah bangun: "Ada kewajiban" bila ada jadwal kuliah atau kegiatan pagi, "Tidak ada" bila kamu bisa bangun tanpa kewajiban.'],
        ]],
        ['shield', 'Privasi', [
            ['Siapa yang bisa melihat catatan saya?', 'Hanya tim peneliti, dengan kode peserta, bukan nama atau NIM. Data tidak ditampilkan ke publik.'],
        ]],
    ]));
    $contacts = array_filter([
        'Bantuan teknis' => $info['contact_technical'],
        'Kontak peneliti' => $info['contact_researcher'],
        'Keluhan kesehatan tidur' => $info['health_help'],
    ]);
@endphp

@section('content')
    <div class="mb-8">
        <h1 class="page-title">Bantuan dan Informasi</h1>
        <p class="mt-2 muted">Jawaban untuk kendala yang paling sering muncul.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-[1.4fr_0.6fr]">
        <div class="space-y-8">
            @foreach ($sections as [$icon, $title, $items])
                <section>
                    <h2 class="mb-3 flex items-center gap-2 font-bold"><x-icon :name="$icon" class="h-5 w-5 text-brand" />{{ $title }}</h2>
                    <div class="divide-y divide-ink/5 rounded-[var(--radius-card)] bg-surface ring-1 ring-ink/5">
                        @foreach ($items as [$q, $a])
                            <details class="group px-5 py-4">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">{{ $q }}<x-icon name="plus" class="h-5 w-5 text-brand transition group-open:rotate-45" /></summary>
                                <p class="mt-2 text-[15px] text-ink/70">{{ $a }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <aside class="space-y-4 lg:pt-9">
            <section class="card">
                <h2 class="mb-2 flex items-center gap-2 font-bold"><x-icon name="book" class="h-5 w-5 text-brand" />Panduan penggunaan</h2>
                <ol class="list-decimal space-y-1.5 pl-5 text-sm text-ink/75">
                    <li>Cek Beranda setiap hari untuk tugas hari ini.</li>
                    <li>Isi {{ $intervention ? 'Sleep Tracker' : 'Catatan Tidur' }} setiap pagi untuk tidur semalam.</li>
                    <li>Isi kuesioner saat jendela pengukuran terbuka.</li>
                    @if (auth()->user()->isComparison())<li>Baca artikel edukasi yang terbit setiap Senin.</li>@endif
                </ol>
                @if ($info['guide_url'])
                    <a href="{{ $info['guide_url'] }}" target="_blank" rel="noopener" class="btn-secondary btn-sm mt-4">Buka panduan lengkap</a>
                @endif
            </section>

            @foreach ($contacts as $title => $text)
                <section class="card">
                    <h2 class="mb-1 font-bold">{{ $title }}</h2>
                    <p class="text-sm whitespace-pre-line text-ink/75">{{ $text }}</p>
                </section>
            @endforeach

            <section class="panel-lavender">
                <h2 class="mb-2 font-bold">Hubungi tim peneliti</h2>
                <p class="mb-4 text-sm text-ink/70">Untuk kendala login, pengisian, atau bila ingin berhenti dari program.</p>
                <a href="{{ route('profile') }}" class="btn-primary btn-sm">Buka profil</a>
            </section>
            <p class="text-xs muted">Program ini tidak menggantikan konsultasi tenaga kesehatan bila kamu memiliki keluhan tidur yang bermakna.</p>
        </aside>
    </div>
@endsection
