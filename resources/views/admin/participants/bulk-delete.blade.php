@extends('layouts.admin', ['title' => 'Hapus peserta'])

@section('content')
    @php
        $withData = $participants->filter(fn ($u) => ! empty($data[$u->id]));
    @endphp
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.participants.index') }}" class="btn-ghost btn-sm mb-4 -ml-3"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke daftar peserta</a>
        @include('admin.partials.page-head', ['heading' => 'Hapus '.$participants->count().' peserta?', 'sub' => 'Akun beserta seluruh datanya dihapus permanen. Database dicadangkan otomatis sebelum penghapusan.'])

        <section class="card mt-6 overflow-hidden p-0">
            <table class="data-table">
                <thead><tr><th>Kode</th><th>Kelompok</th><th>Data yang ikut terhapus</th></tr></thead>
                <tbody>
                    @foreach ($participants as $u)
                        <tr>
                            <td class="font-semibold">{{ $u->username }}</td>
                            <td>{{ config('ritnova.groups')[$u->study_group] ?? 'Belum ditetapkan' }}</td>
                            <td class="text-sm">
                                @forelse ($data[$u->id] as $label => $n)
                                    <span class="whitespace-nowrap">{{ $label }} <span class="num">{{ $n }}</span></span>@if (! $loop->last), @endif
                                @empty
                                    <span class="muted">Belum ada data penelitian</span>
                                @endforelse
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        @if ($withData->isNotEmpty())
            <p class="mt-4 rounded-xl bg-peach/60 px-4 py-3 text-sm text-warn-ink">
                {{ $withData->count() }} akun sudah punya data penelitian. Hapus hanya bila ini akun uji atau salah impor.
                Peserta asli yang berhenti sebaiknya dicatat <strong>mengundurkan diri</strong> supaya datanya tetap utuh untuk analisis.
            </p>
        @endif

        <form method="POST" action="{{ route('admin.participants.bulk-destroy') }}" class="card mt-6 space-y-4">
            @csrf @method('DELETE')
            @foreach ($participants as $u)<input type="hidden" name="ids[]" value="{{ $u->id }}">@endforeach
            <div>
                <label class="label" for="confirm">Ketik <strong>HAPUS</strong> untuk mengonfirmasi</label>
                <input class="input max-w-48" id="confirm" name="confirm" autocomplete="off" required pattern="HAPUS">
                @error('confirm') <p class="mt-1.5 text-sm text-rose-deep">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap gap-3">
                <button class="btn bg-rose-deep text-white hover:brightness-110"><x-icon name="x" class="h-4 w-4" />Hapus permanen {{ $participants->count() }} peserta</button>
                <a href="{{ route('admin.participants.index') }}" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
@endsection
