@extends('layouts.base', ['title' => 'Tentang RITNOVA'])

@section('body')
    <div class="mx-auto max-w-6xl px-3 pt-3 sm:px-5 sm:pt-5">
        {{-- 01 / Hero: panel malam dengan navigasi konsisten --}}
        <section id="hero" class="panel-night px-6 pt-5 pb-12 sm:px-10 md:pb-16">
            <header class="relative z-10 mb-12 flex items-center justify-between gap-4 md:mb-16">
                <a href="{{ route('landing') }}" class="rounded-lg focus-visible:outline-none" aria-label="Beranda RITNOVA">
                    <x-logo light />
                </a>
                <nav class="hidden items-center gap-1 text-sm md:flex" aria-label="Navigasi utama">
                    <a href="{{ route('landing') }}#cara-kerja" class="rounded-full px-3.5 py-2 text-white/70 transition hover:bg-white/10 hover:text-white">Program</a>
                    <a href="{{ route('landing') }}#fitur" class="rounded-full px-3.5 py-2 text-white/70 transition hover:bg-white/10 hover:text-white">Fitur</a>
                    <a href="{{ route('about') }}" aria-current="page" class="rounded-full bg-white/15 px-3.5 py-2 font-semibold text-white">Tentang</a>
                    <a href="{{ route('landing') }}#faq" class="rounded-full px-3.5 py-2 text-white/70 transition hover:bg-white/10 hover:text-white">FAQ</a>
                </nav>
                <div class="flex items-center gap-2">
                    <x-theme-switch on-night class="md:-mt-5 md:mr-1" />
                    <a href="{{ route('login') }}" class="btn-on-night btn-sm">Masuk</a>
                </div>
            </header>

            @if ($visible['hero'] ?? true)
                <div class="relative z-10 max-w-3xl">
                    <span class="mb-5 inline-flex rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-[#EBE7FF]">ABOUT RITNOVA</span>
                    <h1 class="mb-5 text-[40px] leading-[1.05] font-bold sm:text-[56px]">Kenali ritmemu.<br>Selaraskan harimu.</h1>
                    <p class="mb-8 max-w-xl text-lg leading-relaxed text-white/75">Ilmu pengetahuan untuk memahami ritme kehidupan manusia.</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#program" class="btn-on-night min-h-11 px-6 py-3 text-[15px]">Mengenal RITNOVA</a>
                        <a href="{{ route('landing') }}" class="inline-flex min-h-11 items-center rounded-[var(--radius-control)] px-5 py-3 text-[15px] font-semibold text-white/80 ring-1 ring-white/20 transition hover:bg-white/10 hover:text-white">Kembali ke beranda</a>
                    </div>
                </div>
            @endif

            {{-- Orbit dekoratif subtil sesuai arahan visual TOR --}}
            <svg class="pointer-events-none absolute -top-24 -right-24 h-[26rem] w-[26rem] text-white/[0.06]" viewBox="0 0 320 320" fill="none" aria-hidden="true">
                <circle cx="160" cy="160" r="80" stroke="currentColor" stroke-width="1" />
                <circle cx="160" cy="160" r="115" stroke="currentColor" stroke-width="1" />
                <circle cx="160" cy="160" r="150" stroke="currentColor" stroke-width="1" />
                <circle cx="92" cy="126" r="4" fill="#B6A5FA" fill-opacity="0.7" />
                <circle cx="242" cy="68" r="5" fill="#F5B38E" fill-opacity="0.8" />
            </svg>
        </section>
    </div>

    <main class="mx-auto max-w-[1120px] px-5 sm:px-6">
        {{-- Navigasi ringkas mobile agar mudah berpindah ke beranda --}}
        <div class="mt-4 flex items-center justify-between gap-2 text-sm md:hidden">
            <a href="{{ route('landing') }}" class="inline-flex min-h-11 items-center gap-1.5 font-medium text-brand">
                <x-icon name="arrow-left" class="h-4 w-4" /> Beranda
            </a>
            <div class="flex items-center gap-3 muted">
                <a href="{{ route('landing') }}#cara-kerja" class="py-2 hover:text-brand">Program</a>
                <a href="{{ route('landing') }}#faq" class="py-2 hover:text-brand">FAQ</a>
            </div>
        </div>

        {{-- 02 / Who We Are --}}
        @if ($visible['program'] ?? true)
            <section id="program" class="border-b border-ink/5 py-12 md:py-16">
                <div class="grid gap-8 md:grid-cols-[0.85fr_1.15fr] md:gap-12">
                    <div>
                        <p class="eyebrow mb-2 uppercase tracking-wider">Who We Are</p>
                        <h2 class="text-3xl leading-tight font-bold sm:text-4xl">Science, technology, and the rhythm of human life.</h2>
                    </div>
                    <div class="space-y-4 text-justify text-base leading-[1.7] text-ink/85 sm:text-[17px]">
                        <p>RITNOVA merupakan inisiatif kesehatan digital yang berangkat dari ketertarikan terhadap hubungan antara ritme biologis, perilaku manusia, dan dinamika kehidupan sosial.</p>
                        <p>Dikembangkan melalui pendekatan ilmu promosi kesehatan, ilmu perilaku, kesehatan sirkadian, dan teknologi digital, RITNOVA berupaya mendekatkan pemahaman ilmiah mengenai kesehatan tidur dengan kehidupan sehari-hari.</p>
                        <p>Melalui edukasi multimedia, pemantauan mandiri, penetapan sasaran, dan refleksi perilaku, RITNOVA dirancang untuk membantu individu mengenali ritme dirinya, memahami berbagai hambatan, dan mengembangkan kebiasaan tidur yang lebih sehat.</p>
                        <p>RITNOVA saat ini dikembangkan dalam konteks penelitian magister ilmu kesehatan masyarakat di Universitas Hasanuddin, dengan fokus pada pengelolaan <i>social jetlag</i> di kalangan mahasiswa.</p>
                    </div>
                </div>
            </section>
        @endif

        {{-- 03 / Behind the Name & Meaning Behind the Symbol --}}
        @if ($visible['identity'] ?? true)
            <section id="identity" class="border-b border-ink/5 py-12 md:py-16">
                <div class="mb-10">
                    <p class="eyebrow mb-2 uppercase tracking-wider">Behind the Name</p>
                    <h2 class="mb-6 text-3xl leading-tight font-bold sm:text-4xl">Rhythm, Renewal, and the Science of Change.</h2>

                    <div class="grid items-start gap-6 md:grid-cols-[0.85fr_1.15fr] md:gap-8">
                        <div class="panel-night p-6 sm:p-7">
                            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-4">
                                <div>
                                    <div class="text-3xl font-bold tracking-tight text-[#B6A5FA] sm:text-4xl">RIT</div>
                                    <div class="mt-1 text-sm font-medium text-white/80">Rhythm</div>
                                </div>
                                <div class="text-2xl font-light text-white/40">+</div>
                                <div>
                                    <div class="text-3xl font-bold tracking-tight text-[#F5B38E] sm:text-4xl">NOVA</div>
                                    <div class="mt-1 text-sm font-medium text-white/80">Renewal</div>
                                </div>
                            </div>
                            <p class="mt-6 border-t border-white/10 pt-4 text-lg font-semibold italic text-white/90">A New Understanding of Rhythm.</p>
                        </div>

                        <div class="card flex flex-col justify-center space-y-4 p-6 text-justify text-base leading-[1.7] text-ink/85 sm:p-8">
                            <p>Nama RITNOVA merepresentasikan pertemuan antara ritme dan pembaruan.</p>
                            <p><strong>RIT</strong> terinspirasi dari kata <i>rhythm</i>, menggambarkan ritme biologis yang bekerja di dalam diri manusia serta interaksinya dengan kehidupan sehari-hari.</p>
                            <p><strong>NOVA</strong> merepresentasikan kebaruan dan pembaruan, sebuah kesempatan untuk melihat kembali sesuatu yang selama ini dianggap sederhana melalui perspektif ilmu pengetahuan.</p>
                            <p>Keduanya membentuk sebuah filosofi bahwa perubahan tidak selalu berarti menjadi seseorang yang berbeda. Terkadang, perubahan justru bermula dari memahami kembali diri kita sendiri.</p>
                            <p>RITNOVA membawa semangat tersebut melalui integrasi ilmu pengetahuan, teknologi, dan pendekatan perubahan perilaku yang berpusat pada manusia.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <p class="eyebrow mb-2 uppercase tracking-wider">The Meaning Behind the Symbol</p>
                    <h2 class="mb-6 text-3xl leading-tight font-bold sm:text-4xl">A quiet symbol of rhythm and renewal.</h2>

                    <div class="grid items-start gap-6 md:grid-cols-[0.85fr_1.15fr] md:gap-8">
                        <div class="panel-night flex flex-col justify-center gap-6 p-6 sm:p-7">
                            <div class="flex items-center gap-5">
                                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white shadow-sm">
                                    <svg viewBox="0 0 64 64" class="h-14 w-14" role="img" aria-label="Logo RITNOVA">
                                        <path d="M28.85 16.04 A18 18 0 1 0 47.96 35.15 A14 14 0 0 1 28.85 16.04 Z" fill="#5948B8" />
                                        <circle cx="48" cy="15" r="3" fill="#F5B38E" />
                                    </svg>
                                </div>
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <div class="text-xs font-semibold tracking-wider text-[#B6A5FA]">01 / BULAN SABIT</div>
                                        <p class="text-white/85">Ritme, istirahat dan siklus kehidupan.</p>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold tracking-wider text-[#F5B38E]">02 / TITIK PEACH</div>
                                        <p class="text-white/85">Kesadaran baru dan kemungkinan perubahan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card flex flex-col justify-center space-y-4 p-6 text-justify text-base leading-[1.7] text-ink/85 sm:p-8">
                            <p>Bulan sabit pada simbol RITNOVA merepresentasikan ritme dan waktu beristirahat, sebuah pengingat bahwa kesehatan juga dibentuk oleh bagian kehidupan yang berlangsung ketika kita terlelap.</p>
                            <p>Titik berwarna hangat melambangkan munculnya kesadaran baru: kesempatan untuk memahami kembali kebiasaan yang selama ini terasa biasa. Perpaduan ungu dan aksen hangat menyatukan nuansa ilmiah, ketenangan, serta perhatian terhadap manusia.</p>
                            <p>Bentuk yang sederhana mencerminkan semangat RITNOVA untuk membawa pemahaman ilmiah yang kompleks lebih dekat dengan kehidupan sehari-hari.</p>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- 04 / The Change We Seek (tersembunyi otomatis pada Mode Research) --}}
        @if ($visible['change'] ?? false)
            <section id="change" class="border-b border-ink/5 py-12 md:py-16">
                <div class="mb-10 max-w-2xl">
                    <p class="eyebrow mb-2 uppercase tracking-wider">The Change We Seek</p>
                    <h2 class="mb-4 text-3xl leading-tight font-bold sm:text-4xl">From Awareness to Autonomy.</h2>
                    <p class="text-base leading-[1.7] muted sm:text-[17px]">RITNOVA berangkat dari pemahaman bahwa mengetahui pentingnya tidur tidak selalu berarti mampu mengelolanya. Perubahan yang ingin didukung bukan sekadar menggeser jam tidur, melainkan mengenali kebutuhan tubuh, memahami hambatan, dan menemukan penyesuaian yang realistis dalam kehidupan sehari-hari.</p>
                </div>

                <ol class="space-y-4">
                    @foreach ([
                        ['01', 'Rediscover / Mengenali kembali', 'Memberikan ruang bagi tidur sebagai bagian penting dari kesehatan.'],
                        ['02', 'Understand / Memahami', 'Mengenali ritme biologis dan konteks yang membentuk kebiasaan tidur.'],
                        ['03', 'Realign / Menyelaraskan', 'Mencoba penyesuaian yang sesuai kebutuhan tubuh dan kewajiban nyata.'],
                        ['04', 'Sustain / Mempertahankan', 'Mengembangkan konsistensi tanpa tuntutan kesempurnaan.'],
                        ['05', 'Autonomy / Mengelola secara mandiri', 'Mengevaluasi dan menyesuaikan kebiasaan secara berkelanjutan.'],
                    ] as [$num, $stepTitle, $stepDesc])
                        <li class="card flex items-start gap-4 p-5 sm:items-center sm:gap-6 sm:p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-night text-sm font-bold text-white num">{{ $num }}</span>
                            <div>
                                <h3 class="text-base font-bold sm:text-lg">{{ $stepTitle }}</h3>
                                <p class="mt-0.5 text-sm leading-relaxed muted sm:text-[15px]">{{ $stepDesc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <p class="mt-8 text-base italic text-ink/75">Perubahan tidak harus sempurna. Ia dapat dimulai dari pemahaman yang lebih baik tentang diri sendiri.</p>
            </section>
        @endif

        {{-- 05 / Built on Science --}}
        @if ($visible['science'] ?? true)
            <section id="science" class="border-b border-ink/5 py-12 md:py-16">
                <div class="mb-10 max-w-2xl">
                    <p class="eyebrow mb-2 uppercase tracking-wider">Built on Science</p>
                    <h2 class="mb-4 text-3xl leading-tight font-bold sm:text-4xl">Built on Science. Designed for Humans.</h2>
                    <p class="text-base leading-[1.7] muted sm:text-[17px]">RITNOVA dikembangkan melalui pertemuan ilmu promosi kesehatan, ilmu perilaku, kesehatan sirkadian, dan teknologi digital. Keempat bidang tersebut membantu memahami bagaimana ritme biologis berinteraksi dengan kebiasaan serta tuntutan kehidupan sosial.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ([
                        ['shield', 'Health Promotion', 'Mendukung kemampuan individu memahami dan mengelola kesehatannya.'],
                        ['activity', 'Behavioral Science', 'Memahami bagaimana kebiasaan terbentuk dan bagaimana perubahan dapat didukung.'],
                        ['moon', 'Circadian Health', 'Memahami hubungan antara waktu biologis dan kehidupan sehari-hari.'],
                        ['sparkle', 'Digital Health', 'Memanfaatkan teknologi untuk mendekatkan pengetahuan dan dukungan perilaku.'],
                    ] as [$icon, $pillar, $desc])
                        <div class="card flex items-start gap-4 p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-lavender text-brand">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <div>
                                <h3 class="text-base font-bold">{{ $pillar }}</h3>
                                <p class="mt-1 text-sm leading-relaxed muted">{{ $desc }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="panel-lavender mt-8 p-6 sm:p-8">
                    <p class="mb-2 text-xs font-semibold tracking-wider text-brand uppercase">Research &amp; Development</p>
                    <p class="text-[15px] leading-[1.7] text-ink/85">RITNOVA dikembangkan dalam konteks penelitian magister ilmu kesehatan masyarakat di Universitas Hasanuddin. Program ini dirancang berdasarkan landasan teori dan literatur ilmiah, sedangkan efektivitasnya terhadap <i>social jetlag</i> masih perlu dievaluasi melalui penelitian. RITNOVA bukan alat diagnosis atau pengganti layanan kesehatan.</p>
                </div>
            </section>
        @endif

        {{-- 06 / The Person Behind the Idea --}}
        @if ($visible['founder'] ?? true)
            <section id="founder" class="border-b border-ink/5 py-12 md:py-16">
                <p class="eyebrow mb-2 uppercase tracking-wider">The Person Behind the Idea</p>
                <h2 class="mb-8 text-3xl leading-tight font-bold sm:text-4xl">Penggagas &amp; Inisiator Penelitian</h2>

                <div class="grid items-start gap-8 md:grid-cols-[17rem_1fr] md:gap-10">
                    <div class="card overflow-hidden p-4">
                        @if (! empty($founder['photo']))
                            <img src="{{ asset($founder['photo']) }}" alt="Potret {{ $founder['name'] ?? 'Syabil Gema Syuhada, S.K.M.' }}" class="aspect-[3/4] w-full rounded-xl bg-white object-cover object-top">
                        @else
                            <div class="panel-night flex aspect-[3/4] w-full flex-col items-center justify-center rounded-xl p-6 text-center">
                                <span class="text-4xl font-bold tracking-wider text-[#B6A5FA]">SGS</span>
                                <span class="mt-2 text-xs text-white/60">Potret resmi</span>
                            </div>
                        @endif
                        <div class="mt-4">
                            <p class="text-[11px] font-semibold tracking-wider text-brand uppercase">{{ $founder['role'] ?? 'Founder & Research Initiator' }}</p>
                            <h3 class="mt-1 text-lg font-bold">{{ $founder['name'] ?? 'Syabil Gema Syuhada, S.K.M.' }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed muted">{{ $founder['focus'] ?? 'Public Health · Behavioral Science · Sleep & Circadian Health' }}</p>
                            <p class="mt-1 text-xs font-medium text-ink/75">{{ $founder['affiliation'] ?? 'Universitas Hasanuddin, Indonesia' }}</p>

                            @if (! empty($founder['links']))
                                <div class="mt-4 flex flex-wrap gap-2 border-t border-ink/5 pt-3">
                                    @foreach ($founder['links'] as $label => $url)
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-9 items-center rounded-lg bg-lavender px-3 py-1.5 text-xs font-semibold text-brand transition hover:bg-lavender-deep">{{ $label }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-4 text-justify text-base leading-[1.75] text-ink/85 sm:text-[17px]">
                        <p>Syabil Gema Syuhada merupakan mahasiswa Magister Ilmu Kesehatan Masyarakat di Universitas Hasanuddin dengan latar belakang keilmuan promosi kesehatan.</p>
                        <p>Ketertarikannya berpusat pada perilaku manusia, kesehatan tidur, serta bagaimana ilmu pengetahuan dan teknologi dapat mendukung perubahan dalam kehidupan sehari-hari.</p>
                        <p>Perjalanan penelitiannya mengenai <i>social jetlag</i> bermula sejak pendidikan sarjana di Universitas Muslim Indonesia. Ketertarikan tersebut kemudian berkembang dari eksplorasi media edukasi kesehatan menuju pemahaman yang lebih mendalam mengenai perubahan perilaku dan kesehatan sirkadian.</p>
                        <p>RITNOVA diinisiasi sebagai bagian dari kesinambungan perjalanan ilmiah tersebut, dengan harapan dapat mendekatkan pemahaman tentang kesehatan tidur kepada kehidupan manusia secara lebih personal dan bermakna.</p>

                        @if ($showAcknowledgements)
                            <div class="card-quiet mt-6 p-6">
                                <h3 class="mb-2 text-base font-bold">Research &amp; Acknowledgements</h3>
                                <p class="text-sm leading-relaxed muted">RITNOVA berkembang dalam proses penelitian akademik yang melibatkan penelaahan ilmiah serta dukungan pengembangan teknis. Kontribusi pembimbing, penelaah, dan kolaborator merupakan bagian penting dalam penyempurnaan program.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- 07 / Teaser Founder's Note (tersembunyi otomatis pada Mode Research) --}}
        @if ($visible['note'] ?? false)
            <section id="note" class="py-12 md:py-16">
                <div class="panel-night p-8 sm:p-12">
                    <div class="max-w-2xl">
                        <span class="mb-4 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tracking-wider text-[#F5B38E] uppercase">Founder’s Note</span>
                        <h2 class="mb-2 text-3xl leading-tight font-bold sm:text-4xl">The Science of the Overlooked</h2>
                        <p class="mb-6 text-base italic text-[#B6A5FA]">A personal reflection on why RITNOVA began.</p>
                        <div class="mb-8 space-y-3 text-base leading-relaxed text-white/80">
                            <p>Ada sesuatu yang menarik dari kehidupan manusia. Semakin akrab kita dengan suatu hal, terkadang semakin jarang kita mempertanyakan maknanya.</p>
                            <p class="font-medium text-white">Tidur adalah salah satunya.</p>
                        </div>
                        <a href="{{ route('about.founders-note') }}" class="btn-on-night min-h-11 px-6 py-3 text-[15px]">
                            Baca refleksi lengkap <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </div>
            </section>
        @endif

        {{-- 08 / Closing --}}
        @if ($visible['closing'] ?? true)
            <section id="closing" class="border-t border-ink/5 py-14 text-center md:py-16">
                <div class="mx-auto max-w-2xl">
                    <h2 class="mb-4 text-3xl font-bold sm:text-4xl">A New Understanding of Rhythm.</h2>
                    <p class="mb-4 text-base leading-[1.7] muted">RITNOVA berangkat dari rasa ingin tahu terhadap sesuatu yang selama ini terasa biasa, dengan harapan dapat mendekatkan pemahaman mengenai kesehatan tidur pada kehidupan sehari-hari.</p>
                    <p class="mb-8 text-base font-semibold text-brand">Kenali ritmemu. Selaraskan harimu.</p>

                    @if ($contacts['researcher'] || $contacts['technical'])
                        <div class="card-quiet mx-auto mb-8 max-w-lg space-y-2 p-5 text-left text-sm">
                            <p class="font-semibold text-ink">Kontak resmi</p>
                            @if ($contacts['researcher'])
                                <p class="muted"><span class="font-medium text-ink/80">Peneliti:</span> {{ $contacts['researcher'] }}</p>
                            @endif
                            @if ($contacts['technical'])
                                <p class="muted"><span class="font-medium text-ink/80">Bantuan teknis:</span> {{ $contacts['technical'] }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('landing') }}" class="btn-secondary min-h-11 px-6 py-3">Kembali ke beranda</a>
                        <a href="{{ route('landing') }}#privasi" class="btn-ghost min-h-11 px-5 py-3">Privasi &amp; persetujuan</a>
                    </div>
                </div>
            </section>
        @endif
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
