@extends('layouts.base', ['title' => 'Catatan Founder — The Science of the Overlooked'])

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
                <h1 class="mb-3 text-3xl leading-[1.12] font-bold sm:text-4xl">The Science of the Overlooked</h1>
                <p class="text-lg italic muted">A personal reflection on why RITNOVA began.</p>
            </header>

            <div class="grid items-start gap-8 md:grid-cols-[20rem_1fr] lg:grid-cols-[22rem_1fr] lg:gap-12">
                <figure class="md:sticky md:top-8">
                    <div class="overflow-hidden rounded-[var(--radius-card)] bg-surface ring-1 ring-ink/5 shadow-[var(--shadow-card)]">
                        <img src="{{ asset('images/syabil-founders-note.jpg') }}" alt="Syabil Gema Syuhada, penggagas RITNOVA" class="w-full object-cover">
                    </div>
                    <figcaption class="mt-2.5 text-xs muted">Syabil Gema Syuhada — Founder &amp; Research Initiator of RITNOVA</figcaption>
                </figure>

                <div>
                    <div class="space-y-6 text-justify text-base leading-[1.75] text-ink/90 sm:text-[18px]">
                        <p>Ada sesuatu yang menarik dari kehidupan manusia. Semakin akrab kita dengan suatu hal, terkadang semakin jarang kita mempertanyakan maknanya.</p>

                        <p>Tidur adalah salah satunya.</p>

                        <p>Selama mempelajari ilmu kesehatan masyarakat, saya banyak belajar tentang bagaimana pilihan makanan, aktivitas fisik, lingkungan, dan berbagai kebiasaan membentuk kesehatan manusia. Kita belajar memahami apa yang perlu dikonsumsi, apa yang perlu dibatasi, dan bagaimana berbagai faktor risiko penyakit dapat dicegah.</p>

                        <p>Namun, perhatian saya perlahan tertuju pada bagian lain dari kehidupan yang terasa begitu alamiah, begitu dekat, tetapi sering kali diterima sebagaimana adanya.</p>

                        <p>Barangkali karena tidur merupakan proses biologis yang berlangsung setiap hari, kita terbiasa menganggapnya sebagai sesuatu yang sudah dipahami. Selama kita dapat tertidur dan kembali terbangun, seolah tidak banyak hal yang perlu dipertanyakan.</p>

                        <p>Semakin saya mempelajarinya, semakin saya menyadari bahwa tidur tidak sesederhana itu.</p>

                        <p>Di dalamnya terdapat ritme biologis yang bekerja tanpa selalu kita sadari, sementara di luar diri kita terdapat kehidupan sosial dengan segala tuntutan waktunya. Keduanya tidak selalu berjalan selaras. Di antara keduanya, terdapat manusia yang berusaha memenuhi tanggung jawab, membangun kebiasaan, dan menyesuaikan diri dengan kehidupan yang terus berubah.</p>

                        <p>Hal tersebut membawa saya pada sebuah pertanyaan: mengapa kita begitu memperhatikan bagaimana manusia menjalani kehidupannya ketika terjaga, tetapi belum tentu memberikan perhatian yang sama terhadap bagaimana tubuhnya menjalani waktu untuk beristirahat?</p>

                        <p>Ketertarikan ini kemudian berkembang melalui perjalanan penelitian saya mengenai kesehatan tidur dan <i>social jetlag</i>. Dari sana, saya mulai memahami bahwa persoalan kesehatan tidur tidak hanya berkaitan dengan proses biologis, tetapi juga dengan perilaku, lingkungan, dan kemampuan seseorang untuk melakukan perubahan di tengah realitas kehidupannya.</p>

                        <p>RITNOVA lahir sebagai bagian dari perjalanan tersebut.</p>

                        <p>Melalui pendekatan ilmu perilaku, kesehatan sirkadian, promosi kesehatan, dan teknologi digital, RITNOVA dikembangkan sebagai sebuah upaya untuk membantu manusia lebih memahami ritme kehidupannya dan membangun perubahan yang dapat dijalani secara berkelanjutan.</p>

                        <p>Saya tidak memulainya karena telah memiliki seluruh jawaban. Justru karena masih banyak hal yang ingin saya pahami.</p>

                        <p>Bagi saya, ilmu pengetahuan tidak selalu harus bermula dari sesuatu yang luar biasa. Terkadang, ia berawal dari keberanian untuk melihat kembali sesuatu yang selama ini dianggap biasa, dengan cara yang sedikit berbeda.</p>

                        <p>Dan mungkin, memahami kehidupan yang lebih sehat dapat dimulai dari memahami kembali bagaimana kita beristirahat.</p>
                    </div>

                    <footer class="mt-12 border-t border-ink/10 pt-8">
                        <p class="text-base font-bold text-ink">Syabil Gema Syuhada</p>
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
