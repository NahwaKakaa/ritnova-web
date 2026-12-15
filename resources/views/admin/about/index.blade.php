@extends('layouts.admin', ['title' => 'Halaman Tentang & Founder'])

@section('content')
    <div class="mb-7 flex flex-wrap items-start justify-between gap-4">
        @include('admin.partials.page-head', [
            'heading' => 'Halaman Tentang & Profil Founder',
            'sub' => 'Kelola konten publik /about, profil dan foto founder, serta kendali publikasi untuk integritas penelitian (RCT).',
        ])
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('about') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary btn-sm">Lihat /about</a>
            @if (($values['about_mode'] ?? 'brand') === 'brand' && ($values['about_section_note'] ?? 'published') === 'published')
                <a href="{{ route('about.founders-note') }}" target="_blank" rel="noopener noreferrer" class="btn-ghost btn-sm">Lihat Catatan Founder</a>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- 1. Kendali Publikasi & Integritas RCT --}}
        <section class="card space-y-5">
            <div>
                <h2 class="text-lg font-bold">Kendali Publikasi &amp; Mode RCT</h2>
                <p class="mt-1 text-sm muted">Atur apakah halaman publik menampilkan versi penuh (Brand) atau versi netral (Research) selama masa pengukuran.</p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="choice">
                    <input type="radio" name="about_mode" value="brand" @checked(old('about_mode', $values['about_mode']) === 'brand')>
                    <span>
                        <span class="block font-semibold">Mode B — Brand (Penuh)</span>
                        <span class="block text-xs muted">Menampilkan seluruh section termasuk Arah Perubahan dan Catatan Founder.</span>
                    </span>
                </label>
                <label class="choice">
                    <input type="radio" name="about_mode" value="research" @checked(old('about_mode', $values['about_mode']) === 'research')>
                    <span>
                        <span class="block font-semibold">Mode A — Research (Netral)</span>
                        <span class="block text-xs muted">Menahan Arah Perubahan &amp; Catatan Founder di server (404) selama RCT.</span>
                    </span>
                </label>
            </div>

            <div>
                <p class="label mb-2">Visibilitas per section di halaman <code>/about</code></p>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    @foreach ($sections as $key => $label)
                        @php $field = 'about_section_'.$key; @endphp
                        <div class="flex items-center justify-between gap-3 rounded-[var(--radius-control)] border border-ink/10 px-3.5 py-2.5">
                            <label for="{{ $field }}" class="text-sm font-medium">{{ $label }}</label>
                            <select id="{{ $field }}" name="{{ $field }}" class="rounded-lg border border-ink/10 bg-surface px-2.5 py-1.5 text-xs font-semibold">
                                <option value="published" @selected(old($field, $values[$field]) === 'published')>Tampil</option>
                                <option value="hidden" @selected(old($field, $values[$field]) === 'hidden')>Sembunyikan</option>
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-ink/5 pt-4">
                <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-medium">
                    <input type="checkbox" name="about_show_acknowledgements" value="1" @checked(old('about_show_acknowledgements', $values['about_show_acknowledgements']) === '1')>
                    <span>Tampilkan blok <i>Research &amp; Acknowledgements</i> (pembimbing/kolaborator)</span>
                </label>
                <div class="mt-3">
                    <label class="label" for="about_acknowledgements_text">Teks Research &amp; Acknowledgements</label>
                    <textarea class="input" id="about_acknowledgements_text" name="about_acknowledgements_text" rows="2">{{ old('about_acknowledgements_text', $values['about_acknowledgements_text']) }}</textarea>
                </div>
            </div>
        </section>

        {{-- 2. Profil & Foto Founder --}}
        <section class="card space-y-5">
            <div>
                <h2 class="text-lg font-bold">Profil &amp; Foto Founder</h2>
                <p class="mt-1 text-sm muted">Ditampilkan pada section <i>The Person Behind the Idea</i> di <code>/about</code>. Unggah foto baru untuk mengganti foto saat ini.</p>
            </div>

            <div class="grid items-start gap-5 sm:grid-cols-[11rem_1fr]">
                <div>
                    <img src="{{ \App\Support\AboutContent::photoUrl($values['about_founder_photo']) }}" alt="Foto founder saat ini" class="aspect-[3/4] w-full rounded-xl bg-white object-cover object-top ring-1 ring-ink/10">
                    @if (str_starts_with($values['about_founder_photo'], \App\Support\AboutContent::MEDIA_PREFIX))
                        <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs muted">
                            <input type="checkbox" name="reset_founder_photo" value="1">
                            <span>Kembalikan foto bawaan</span>
                        </label>
                    @endif
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="label" for="founder_photo">Ganti foto profil founder (JPG/PNG/WEBP, maks 4 MB)</label>
                        <input class="input py-2 text-sm" id="founder_photo" name="founder_photo" type="file" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="about_founder_name">Nama &amp; gelar</label>
                            <input class="input" id="about_founder_name" name="about_founder_name" value="{{ old('about_founder_name', $values['about_founder_name']) }}" required>
                        </div>
                        <div>
                            <label class="label" for="about_founder_role">Peran</label>
                            <input class="input" id="about_founder_role" name="about_founder_role" value="{{ old('about_founder_role', $values['about_founder_role']) }}" required>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="about_founder_focus">Fokus keilmuan</label>
                            <input class="input" id="about_founder_focus" name="about_founder_focus" value="{{ old('about_founder_focus', $values['about_founder_focus']) }}" required>
                        </div>
                        <div>
                            <label class="label" for="about_founder_affiliation">Institusi / afiliasi</label>
                            <input class="input" id="about_founder_affiliation" name="about_founder_affiliation" value="{{ old('about_founder_affiliation', $values['about_founder_affiliation']) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="label" for="about_founder_bio">Biografi founder (pisahkan antarparagraf dengan satu baris kosong)</label>
                <textarea class="input" id="about_founder_bio" name="about_founder_bio" rows="7" required>{{ old('about_founder_bio', $values['about_founder_bio']) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="label" for="about_founder_linkedin">URL LinkedIn (opsional)</label>
                    <input class="input" id="about_founder_linkedin" name="about_founder_linkedin" type="url" placeholder="https://linkedin.com/in/..." value="{{ old('about_founder_linkedin', $values['about_founder_linkedin']) }}">
                </div>
                <div>
                    <label class="label" for="about_founder_scholar">URL Google Scholar (opsional)</label>
                    <input class="input" id="about_founder_scholar" name="about_founder_scholar" type="url" placeholder="https://scholar.google.com/..." value="{{ old('about_founder_scholar', $values['about_founder_scholar']) }}">
                </div>
                <div>
                    <label class="label" for="about_founder_researchgate">URL ResearchGate (opsional)</label>
                    <input class="input" id="about_founder_researchgate" name="about_founder_researchgate" type="url" placeholder="https://researchgate.net/..." value="{{ old('about_founder_researchgate', $values['about_founder_researchgate']) }}">
                </div>
            </div>
        </section>

        {{-- 3. Catatan Founder (/about/founders-note) --}}
        <section class="card space-y-5">
            <div>
                <h2 class="text-lg font-bold">Catatan Founder (<code>/about/founders-note</code>)</h2>
                <p class="mt-1 text-sm muted">Foto personal dan naskah refleksi. Sesuai TOR, jaga keutuhan naskah yang telah disetujui founder.</p>
            </div>

            <div class="grid items-start gap-5 sm:grid-cols-[11rem_1fr]">
                <div>
                    <img src="{{ \App\Support\AboutContent::photoUrl($values['about_note_photo']) }}" alt="Foto Catatan Founder saat ini" class="aspect-[3/4] w-full rounded-xl bg-surface object-cover ring-1 ring-ink/10">
                    @if (str_starts_with($values['about_note_photo'], \App\Support\AboutContent::MEDIA_PREFIX))
                        <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs muted">
                            <input type="checkbox" name="reset_note_photo" value="1">
                            <span>Kembalikan foto bawaan</span>
                        </label>
                    @endif
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="label" for="note_photo">Ganti foto Catatan Founder (JPG/PNG/WEBP, maks 4 MB)</label>
                        <input class="input py-2 text-sm" id="note_photo" name="note_photo" type="file" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div>
                        <label class="label" for="about_note_title">Judul artikel</label>
                        <input class="input" id="about_note_title" name="about_note_title" value="{{ old('about_note_title', $values['about_note_title']) }}" required>
                    </div>
                    <div>
                        <label class="label" for="about_note_subtitle">Subjudul</label>
                        <input class="input" id="about_note_subtitle" name="about_note_subtitle" value="{{ old('about_note_subtitle', $values['about_note_subtitle']) }}" required>
                    </div>
                </div>
            </div>

            <div>
                <label class="label" for="about_note_body">Isi naskah Catatan Founder (pisahkan antarparagraf dengan satu baris kosong)</label>
                <textarea class="input" id="about_note_body" name="about_note_body" rows="12" required>{{ old('about_note_body', $values['about_note_body']) }}</textarea>
            </div>
        </section>

        {{-- 4. Teks Utama Halaman /about --}}
        <section class="card space-y-5">
            <div>
                <h2 class="text-lg font-bold">Konten Utama Halaman <code>/about</code></h2>
                <p class="mt-1 text-sm muted">Hero, profil program (<i>Who We Are</i>), dan penutup halaman.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="about_hero_title">Judul Hero (gunakan Enter untuk baris baru)</label>
                    <textarea class="input" id="about_hero_title" name="about_hero_title" rows="2" required>{{ old('about_hero_title', $values['about_hero_title']) }}</textarea>
                </div>
                <div>
                    <label class="label" for="about_hero_subtitle">Subjudul Hero</label>
                    <textarea class="input" id="about_hero_subtitle" name="about_hero_subtitle" rows="2" required>{{ old('about_hero_subtitle', $values['about_hero_subtitle']) }}</textarea>
                </div>
            </div>

            <div class="grid items-start gap-5 sm:grid-cols-[12rem_1fr]">
                <div>
                    <img src="{{ \App\Support\AboutContent::photoUrl($values['about_program_photo']) }}" alt="Gambar Who We Are saat ini" class="w-full rounded-xl bg-surface object-cover ring-1 ring-ink/10">
                    @if (str_starts_with($values['about_program_photo'], \App\Support\AboutContent::MEDIA_PREFIX))
                        <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs muted">
                            <input type="checkbox" name="reset_program_photo" value="1">
                            <span>Kembalikan gambar bawaan</span>
                        </label>
                    @endif
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="label" for="program_photo">Ganti gambar pendukung Who We Are (JPG/PNG/WEBP, maks 4 MB)</label>
                        <input class="input py-2 text-sm" id="program_photo" name="program_photo" type="file" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div>
                        <label class="label" for="about_program_title">Judul Who We Are</label>
                        <input class="input" id="about_program_title" name="about_program_title" value="{{ old('about_program_title', $values['about_program_title']) }}" required>
                    </div>
                </div>
            </div>
            <div>
                <label class="label" for="about_program_body">Isi Who We Are (pisahkan antarparagraf dengan satu baris kosong)</label>
                <textarea class="input" id="about_program_body" name="about_program_body" rows="7" required>{{ old('about_program_body', $values['about_program_body']) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="about_closing_title">Judul Penutup</label>
                    <input class="input" id="about_closing_title" name="about_closing_title" value="{{ old('about_closing_title', $values['about_closing_title']) }}" required>
                </div>
                <div>
                    <label class="label" for="about_closing_body">Teks Penutup</label>
                    <textarea class="input" id="about_closing_body" name="about_closing_body" rows="2" required>{{ old('about_closing_body', $values['about_closing_body']) }}</textarea>
                </div>
            </div>
        </section>

        <div class="flex items-center gap-3">
            <button class="btn-primary px-6">Simpan Perubahan</button>
        </div>
    </form>
@endsection
