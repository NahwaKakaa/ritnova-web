@extends('layouts.admin', ['title' => 'Artikel minggu '.$article->week])

@section('content')
    <a href="{{ route('admin.articles.index') }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline"><x-icon name="arrow-left" class="h-4 w-4" />Semua artikel</a>

    <div class="mb-7">
        @include('admin.partials.page-head', ['heading' => 'Minggu '.$article->week.': '.$article->title, 'sub' => 'Versi saat ini: '.$article->version.'. Mengubah judul atau isi membuat versi baru; peserta yang sudah membaca tetap tercatat dengan versi yang mereka terima.'])
    </div>

    <form method="POST" action="{{ route('admin.articles.update', $article) }}" class="grid gap-6 xl:grid-cols-[1fr_20rem]">
        @csrf @method('PUT')
        <section class="card space-y-4">
            <div>
                <label class="label" for="title">Judul</label>
                <input id="title" name="title" value="{{ old('title', $article->title) }}" class="input" required maxlength="160">
                @error('title') <p class="mt-1.5 text-sm text-rose-deep">{{ $message }}</p> @enderror
            </div>
            <div class="sm:w-56">
                <label class="label" for="read_estimate">Estimasi durasi baca</label>
                <input id="read_estimate" name="read_estimate" value="{{ old('read_estimate', $article->read_estimate) }}" class="input" required maxlength="30">
            </div>
            <div>
                <label class="label" for="body">Isi artikel</label>
                <textarea id="body" name="body" rows="22" class="input font-mono text-sm leading-relaxed" placeholder="Tulis isi artikel di sini.">{{ old('body', $article->body) }}</textarea>
                <p class="mt-1.5 text-xs muted">Pisahkan paragraf dengan baris kosong. Subjudul: awali baris dengan <code>## </code>. Daftar: awali baris dengan <code>- </code>. Tebal: <code>**teks**</code>. Selama isi kosong, peserta melihat "Konten sedang disiapkan tim peneliti".</p>
                @error('body') <p class="mt-1.5 text-sm text-rose-deep">{{ $message }}</p> @enderror
            </div>
        </section>

        <aside class="space-y-4">
            <section class="card">
                <h2 class="mb-2 font-bold">Simpan</h2>
                <p class="mb-4 text-sm muted">Bila judul atau isi berubah, versi naik menjadi {{ $article->version + 1 }}.</p>
                <button class="btn-primary w-full">Simpan artikel</button>
            </section>
            <section class="card">
                <h2 class="mb-3 font-bold">Riwayat versi</h2>
                @forelse ($versions as $v)
                    <p class="flex justify-between gap-3 border-t border-ink/5 py-2 text-sm first:border-0"><span class="font-semibold">Versi {{ $v->version }}</span><span class="muted num">{{ $v->created_at?->translatedFormat('j M Y, H.i') }}</span></p>
                @empty
                    <p class="text-sm muted">Belum ada perubahan isi.</p>
                @endforelse
            </section>
        </aside>
    </form>
@endsection
