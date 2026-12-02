@extends('layouts.admin', ['title' => 'Info & kontak peserta'])

@section('content')
    <div class="mb-7">
        @include('admin.partials.page-head', ['heading' => 'Info & kontak peserta', 'sub' => 'Ditampilkan di Beranda kelompok pembanding dan di halaman Bantuan dan Informasi. Bagian yang dikosongkan tidak ditampilkan.'])
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="card max-w-3xl space-y-5">
        @csrf @method('PUT')
        @foreach (\App\Models\SiteSetting::FIELDS as $key => $label)
            <div>
                <label class="label" for="{{ $key }}">{{ $label }}</label>
                @if (in_array($key, ['study_title', 'guide_url']))
                    <input class="input" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" @if ($key === 'guide_url') type="url" placeholder="https://" @endif>
                @else
                    <textarea class="input" id="{{ $key }}" name="{{ $key }}" rows="{{ $key === 'study_summary' ? 4 : 2 }}">{{ old($key, $values[$key]) }}</textarea>
                @endif
                @error($key) <p class="mt-1.5 text-sm text-rose-deep">{{ $message }}</p> @enderror
            </div>
        @endforeach
        <button class="btn-primary">Simpan</button>
    </form>
@endsection
