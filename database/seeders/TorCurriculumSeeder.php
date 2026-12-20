<?php

namespace Database\Seeders;

use App\Models\LearningSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menyelaraskan materi sesi, video animasi (S03, S06, S09, S12), transkrip, dan
 * bank soal cek pemahaman (2 butir per sesi) sesuai TOR Produksi v1.0.
 * Infografis (S01, S04, S07, S10) sengaja tidak mengisi media_url di seeder ini.
 */
class TorCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = [
            1 => [
                'title' => 'Mengenal Tiga Jam Kehidupan',
                'media_type' => 'infographic',
                'media_url' => implode("\n", [
                    '/media/sessions/s01/panel-01.jpg',
                    '/media/sessions/s01/panel-02.jpg',
                    '/media/sessions/s01/panel-03.jpg',
                    '/media/sessions/s01/panel-04.jpg',
                    '/media/sessions/s01/panel-05.jpg',
                ]),
                'media_alt_text' => 'Infografis 5 panel Sesi 01 Mengenal Tiga Jam Kehidupan: jam biologis, jam sosial, siklus terang-gelap, ritme sirkadian vs tekanan tidur, simulasi SJL 2 jam (MSW 03.00 dan MSF 05.00), perbedaan SJL/durasi pendek/insomnia, serta hari berkewajiban dan hari bebas.',
                'objective' => 'Membedakan SJL, durasi pendek dan insomnia; mengenali konflik waktu biologis, sosial dan cahaya.',
                'key_message' => 'Tidur cukup dan waktu tidur yang selaras adalah dua hal yang berbeda; keduanya perlu diperhatikan.',
                'action_prompt' => 'Peta Dua Jenis Hari: pilih satu hari kuliah/berkewajiban dan satu hari bebas yang benar-benar dialami, lalu catat kewajiban pagi dan jam bangun masing-masing.',
                'estimated_minutes' => 7,
                'quiz' => [
                    [
                        'question' => 'Apa yang dimaksud social jetlag?',
                        'options' => [
                            'Kekurangan durasi tidur',
                            'Selisih titik tengah tidur hari berkewajiban dan hari bebas',
                            'Kesulitan memulai tidur',
                            'Perubahan waktu karena lintas zona waktu',
                        ],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'Jika Sabtu terdapat praktikum wajib, bagaimana jenis hari dicatat?',
                        'options' => [
                            'Hari bebas karena akhir pekan',
                            'Hari bebas jika tidak ada kuliah reguler',
                            'Hari bebas jika tidur cukup',
                            'Hari berkewajiban karena praktikum wajib',
                        ],
                        'correct_index' => 3,
                    ],
                ],
            ],
            2 => [
                'title' => 'Mendengar Jam Tubuh Tanpa Menghakimi',
                'media_type' => 'podcast',
                'media_url' => '/media/sessions/RIT_S02_PODCAST.mp3',
                'objective' => 'Memahami perbedaan ritme sirkadian, tekanan tidur, chronotype, serta mengapa konflik jam biologis dan jam sosial memicu social jetlag.',
                'key_message' => 'Chronotype adalah variasi biologis yang wajar, bukan nilai moral atau diagnosis; kesehatan tidur dinilai bersama durasi dan rasa kantuk.',
                'action_prompt' => 'Amati jam mulai mengantuk dan jam paling segar tubuhmu selama dua hari tanpa menghakimi diri, lalu catat perbedaannya di sleep diary.',
                'estimated_minutes' => 8,
                'transcript_file' => 'RIT_S02_PODCAST_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Apa perbedaan antara ritme sirkadian dan tekanan tidur (sleep pressure)?',
                        'options' => [
                            'Ritme sirkadian mengikuti pola sekitar 24 jam, sedangkan tekanan tidur meningkat selama terjaga dan pulih saat tidur',
                            'Keduanya adalah istilah yang sama untuk lama tidur',
                            'Tekanan tidur hanya muncul pada orang dengan insomnia',
                            'Ritme sirkadian hanya bekerja pada akhir pekan',
                        ],
                        'correct_index' => 0,
                    ],
                    [
                        'question' => 'Bagaimana sikap yang tepat terhadap perbedaan chronotype?',
                        'options' => [
                            'Tipe pagi selalu lebih sehat dan lebih disiplin dibanding tipe malam',
                            'Tipe malam harus langsung didiagnosis sebagai gangguan tidur',
                            'Chronotype adalah variasi preferensi biologis yang wajar, bukan nilai moral atau diagnosis',
                            'Semua orang harus dipaksa tidur pada jam yang persis sama',
                        ],
                        'correct_index' => 2,
                    ],
                ],
            ],
            3 => [
                'title' => 'Mengenal Pola Tidurku',
                'media_type' => 'video',
                'media_url' => '/media/sessions/RIT_S03_ANIM_v01_720p.mp4',
                'objective' => 'Mengisi diary secara tepat, membaca midpoint/SJL serta menetapkan target mikro dan strategi pemulihan awal.',
                'key_message' => 'Catatan yang jujur dan tepat membantu mengenali pola; target pertama adalah tindakan kecil yang aman.',
                'action_prompt' => 'Tetapkan satu target mikro untuk 3–5 hari dan satu rencana pemulihan jika meleset, lalu catat tindakan setiap pagi.',
                'estimated_minutes' => 6,
                'transcript_file' => 'RIT_S03_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Masuk tempat tidur 22.30, baru tertidur 23.15. Catat sleep onset kapan?',
                        'options' => ['22.00', '22.30', '23.00', '23.15'],
                        'correct_index' => 3,
                    ],
                    [
                        'question' => 'Hari berkewajiban tidur 23.00–06.00; hari bebas 01.00–10.00. Berapa SJL?',
                        'options' => ['2 jam', '3 jam', '4 jam', '5 jam'],
                        'correct_index' => 1,
                    ],
                ],
            ],
            4 => [
                'title' => 'Apa yang Menggeser Jam Biologisku?',
                'media_type' => 'infographic',
                'media_url' => implode("\n", [
                    '/media/sessions/s04/panel-01.jpg',
                    '/media/sessions/s04/panel-02.jpg',
                    '/media/sessions/s04/panel-03.jpg',
                    '/media/sessions/s04/panel-04.jpg',
                    '/media/sessions/s04/panel-05.jpg',
                ]),
                'media_alt_text' => 'Infografis 5 panel Sesi 04 Apa yang Menggeser Jam Biologisku: pemicu cahaya, kafein, tidur siang, dan gawai di kamar kos serta Sleep Environment Audit untuk memilih dua penyesuaian yang layak dicoba.',
                'objective' => 'Menentukan dua penyesuaian lingkungan/kebiasaan yang relevan dan mencobanya.',
                'key_message' => 'Perubahan kecil pada lingkungan dan kebiasaan dapat membantu mengelola waktu tidur; pilih yang bisa kamu lakukan.',
                'action_prompt' => 'Sleep Environment Audit: tinjau target sebelumnya, pilih dua penyesuaian spesifik pada pemicu lingkungan atau kebiasaan, lalu catat penerapannya.',
                'estimated_minutes' => 7,
                'quiz' => [
                    [
                        'question' => 'Mengapa perangkat digital menjelang tidur dapat menunda waktu tidur?',
                        'options' => [
                            'Semua perangkat berefek sama',
                            'Selalu meningkatkan kebutuhan tidur',
                            'Cahaya, stimulasi pikiran dan aktivitas digital',
                            'Hanya memengaruhi durasi',
                        ],
                        'correct_index' => 2,
                    ],
                    [
                        'question' => 'Jika kopi sore membuat sulit tertidur, apa penyesuaian terbaik?',
                        'options' => [
                            'Minum lebih awal atau pilih tanpa kafein',
                            'Ganti minuman energi malam',
                            'Pertahankan kopi dan bangun lebih pagi',
                            'Tambah tidur siang tanpa evaluasi kopi',
                        ],
                        'correct_index' => 0,
                    ],
                ],
            ],
            5 => [
                'title' => 'Menata Lingkungan Kos dan Kebiasaan Malam',
                'media_type' => 'podcast',
                'media_url' => '/media/sessions/RIT_S05_PODCAST.mp3',
                'objective' => 'Menjelaskan peran cahaya (zeitgeber), kafein, tidur siang, dan gawai dalam menggeser waktu tidur serta menyiasatinya di lingkungan kos.',
                'key_message' => 'Penyesuaian lingkungan yang realistis—seperti membuka tirai pagi dan meredupkan lampu malam—membantu jam biologis tanpa aturan kaku.',
                'action_prompt' => 'Pilih satu penyesuaian ringan di kamar kos malam ini, misalnya meredupkan lampu atau meletakkan ponsel jauh dari tempat tidur.',
                'estimated_minutes' => 8,
                'transcript_file' => 'RIT_S05_PODCAST_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Mengapa membuka tirai di pagi hari membantu ritme tidur?',
                        'options' => [
                            'Karena matahari langsung menghilangkan kebutuhan tidur',
                            'Cahaya adalah zeitgeber yang memberi sinyal fase aktif bagi jam biologis tubuh',
                            'Agar kamar terlihat lebih rapi sebelum kuliah',
                            'Karena lampu terapi wajib dipakai setiap pagi',
                        ],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'Jika tidur siang membuat sulit tidur di malam hari, langkah apa yang dianjurkan?',
                        'options' => [
                            'Minum kopi lebih banyak di malam hari',
                            'Menahan kantuk seharian tanpa evaluasi',
                            'Menghapus tidur pemulihan secara otomatis selamanya',
                            'Sesuaikan durasi tidur siang menjadi lebih singkat atau lakukan lebih awal',
                        ],
                        'correct_index' => 3,
                    ],
                ],
            ],
            6 => [
                'title' => 'Rancang Jadwal Tidur Idealmu',
                'media_type' => 'video',
                'media_url' => '/media/sessions/RIT_S06_ANIM_v01_720p.mp4',
                'objective' => 'Menyusun jadwal dua jenis hari dengan durasi cukup; menilai keberhasilan awal dan membuat Plan B.',
                'key_message' => 'Jadwal ideal bukan jadwal seragam; susun sesuai kewajiban dan kebutuhan tidur, lalu uji bertahap.',
                'action_prompt' => 'Susun Personal Sleep Plan untuk hari berkewajiban dan hari bebas dengan durasi cukup, strategi penyangga, serta satu Plan B.',
                'estimated_minutes' => 6,
                'transcript_file' => 'RIT_S06_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Apa prinsip menyusun jadwal tidur sehat?',
                        'options' => [
                            'Ikuti teman',
                            'Bangun sedini mungkin',
                            'Sesuaikan kewajiban, kebutuhan tidur dan kecenderungan pribadi',
                            'SJL rendah meski durasi berkurang',
                        ],
                        'correct_index' => 2,
                    ],
                    [
                        'question' => 'Tidur 00.00–06.00 saat kuliah dan 01.00–09.00 saat bebas. Jika bangun bebas dimajukan ke 06.00 tanpa ubah onset, apa kelemahannya?',
                        'options' => [
                            'Kesempatan tidur bebas terpangkas tanpa memperbaiki kekurangan tidur kuliah',
                            'Waktu bangun tidak sama',
                            'Tidur bebas terlalu panjang',
                            'Onset kuliah menjadi lebih awal',
                        ],
                        'correct_index' => 0,
                    ],
                ],
            ],
            7 => [
                'title' => 'Konsisten, Tak Harus Sempurna',
                'media_type' => 'infographic',
                'media_url' => implode("\n", [
                    '/media/sessions/s07/panel-01.jpg',
                    '/media/sessions/s07/panel-02.jpg',
                    '/media/sessions/s07/panel-03.jpg',
                    '/media/sessions/s07/panel-04.jpg',
                    '/media/sessions/s07/panel-05.jpg',
                ]),
                'media_alt_text' => 'Infografis 5 panel Sesi 07 Konsisten, Tak Harus Sempurna: perbedaan keteraturan harian dan SJL, sleep debt dan tidur pemulihan, perbandingan Jalur A (8/9 jam) vs Jalur B (6/6 jam), serta pola Review-Adjust-Repeat.',
                'objective' => 'Menilai keteraturan bersama durasi dan merevisi target yang tidak aman.',
                'key_message' => 'SJL yang menurun tidak otomatis berarti tidur lebih sehat; konsistensi harus menjaga kecukupan tidur.',
                'action_prompt' => 'Bandingkan data terbaru dan awal jika valid, cek durasi serta kantuk, lalu revisi satu target dengan alasan dan rencanakan pengulangan pada konteks tetap.',
                'estimated_minutes' => 7,
                'quiz' => [
                    [
                        'question' => 'SJL A turun dengan tidur kuliah lebih panjang; SJL B turun karena tidur bebas berkurang 9 menjadi 6 jam. Kesimpulan tepat?',
                        'options' => [
                            'Manfaat pasti sama',
                            'B lebih berhasil',
                            'Kualitas tidur keduanya pasti meningkat',
                            'Strategi A lebih sesuai karena kecukupan tidur perlu dilindungi',
                        ],
                        'correct_index' => 3,
                    ],
                    [
                        'question' => 'Strategi mana mendukung konsistensi rutinitas?',
                        'options' => [
                            'Ganti strategi setiap malam',
                            'Ulangi rutinitas setelah aktivitas yang sama',
                            'Tunggu akhir pekan',
                            'Ganti target setelah satu malam',
                        ],
                        'correct_index' => 1,
                    ],
                ],
            ],
            8 => [
                'title' => 'Bertahan Saat Jadwal Berubah',
                'media_type' => 'podcast',
                'media_url' => '/media/sessions/RIT_S08_PODCAST.mp3',
                'objective' => 'Menghindari pemangkasan tidur demi angka SJL nol serta menerapkan habit cue dan Plan B saat jadwal kuliah atau tugas mendadak berubah.',
                'key_message' => 'Konsistensi bukan kesempurnaan; satu malam yang meleset tidak membatalkan usahamu, dan tidur pemulihan tetap harus dilindungi.',
                'action_prompt' => 'Tentukan satu pemicu rutinitas (habit cue) dari kegiatan harianmu dan satu Plan B bila ada tugas mendesak malam hari.',
                'estimated_minutes' => 8,
                'transcript_file' => 'RIT_S08_PODCAST_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Apa risiko memaksa bangun pagi di hari bebas meski baru tertidur larut?',
                        'options' => [
                            'Mengurangi kesempatan tubuh memulihkan sleep debt tanpa memperbaiki kurang tidur hari kuliah',
                            'Membuat jadwal kuliah otomatis berubah',
                            'Menjamin kualitas tidur langsung sempurna',
                            'Menghilangkan kebutuhan tidur di minggu berikutnya',
                        ],
                        'correct_index' => 0,
                    ],
                    [
                        'question' => 'Jika suatu malam rutinitas tidur meleset karena tugas mendesak, apa yang sebaiknya dilakukan?',
                        'options' => [
                            'Hapus catatan malam itu agar dashboard terlihat sempurna',
                            'Hentikan seluruh program karena gagal konsisten',
                            'Tetap catat pengalaman nyata dan kembali ke rutinitas secara bertahap esoknya',
                            'Pangkas tidur siang dan malam berikutnya secara drastis',
                        ],
                        'correct_index' => 2,
                    ],
                ],
            ],
            9 => [
                'title' => 'Tujuh Hari dalam Hidupku',
                'media_type' => 'video',
                'media_url' => '/media/sessions/RIT_S09_ANIM_v01_720p.mp4',
                'objective' => 'Mendemonstrasikan strategi dalam skenario dan menjalankan rencana pada siklus hari berkewajiban dan bebas.',
                'key_message' => 'Tantangan tujuh malam adalah latihan dan pemantauan, bukan kompetisi atau tuntutan berhasil setiap malam.',
                'action_prompt' => 'Jalankan Weekly Rhythm Challenge: satu target selama tujuh malam berikutnya (Jumat M3–Kamis M4) dan catat hasilnya setiap pagi.',
                'estimated_minutes' => 6,
                'transcript_file' => 'RIT_S09_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Tujuan Weekly Rhythm Challenge?',
                        'options' => [
                            'SJL harus nol',
                            'Mencoba strategi, memantau, mengenali hambatan',
                            'Samakan jadwal semua peserta',
                            'Target harus tercapai setiap malam',
                        ],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'Target tercapai empat dari tujuh malam. Apa tindakan tepat?',
                        'options' => [
                            'Catat tujuh malam berhasil',
                            'Hapus tiga catatan',
                            'Ulangi sampai sempurna',
                            'Catat hasil aktual dan evaluasi hambatan',
                        ],
                        'correct_index' => 3,
                    ],
                ],
            ],
            10 => [
                'title' => 'Biarkan Data Tidurmu Bercerita',
                'media_type' => 'infographic',
                'media_url' => implode("\n", [
                    '/media/sessions/s10/panel-01.jpg',
                    '/media/sessions/s10/panel-02.jpg',
                    '/media/sessions/s10/panel-03.jpg',
                    '/media/sessions/s10/panel-04.jpg',
                    '/media/sessions/s10/panel-05.jpg',
                ]),
                'media_alt_text' => 'Infografis Sesi 10 Biarkan Data Tidurmu Bercerita: dashboard dummy ilustrasi, lima hal yang perlu dibaca, simulasi SJL 120 ke 60 menit dan durasi 6 ke 7,5 jam, kriteria validitas 3W dan 2F, serta dua observasi dan satu keputusan.',
                'objective' => 'Menafsirkan grafik secara aman dan memilih strategi penyesuaian berdasarkan data.',
                'key_message' => 'Data membantu membuat keputusan; bukan nilai diri, diagnosis, atau bukti sebab-akibat.',
                'action_prompt' => 'Tulis dua observasi nyata dari data tidurmu (pisahkan dari dugaan penyebab) dan satu keputusan penyesuaian yang realistis.',
                'transcript' => "Panel 1 — Data adalah bahan belajar: Catatan tidur membantu kita melihat hal yang luput dari ingatan, bukan untuk menghakimi diri.\n\nPanel 2 — Lima hal yang perlu dibaca: waktu mulai tidur & bangun, durasi per jenis hari, SJL bila data valid, jumlah malam valid, dan pencapaian tindakan.\n\nPanel 3 — Baca perubahan secara berdampingan: Simulasi SJL 120 ke 60 menit dan durasi kuliah 6 ke 7,5 jam; dua indikator bukan diagnosis.\n\nPanel 4 — Ketika data belum cukup: Kriteria usulan >=3 W + >=2 F. Status belum cukup tidak berarti SJL nol.\n\nPanel 5 — Dua observasi, satu keputusan: Pisahkan pengamatan nyata dari dugaan penyebab, lalu pilih satu tindakan untuk dicoba atau dipertahankan.",
                'estimated_minutes' => 7,
                'quiz' => [
                    [
                        'question' => 'Dashboard menyatakan data belum cukup untuk menghitung SJL. Artinya?',
                        'options' => [
                            'Data belum memenuhi kriteria',
                            'SJL nol',
                            'SJL terlalu tinggi',
                            'Semua catatan tidak valid',
                        ],
                        'correct_index' => 0,
                    ],
                    [
                        'question' => 'SJL turun 120 ke 60 menit; durasi tidur kuliah naik 6 ke 7,5 jam. Interpretasi tepat?',
                        'options' => [
                            'Bebas semua masalah tidur',
                            'Program pasti menyebabkan seluruh perubahan',
                            'Dua indikator membaik; aspek tidur lain tetap perlu diperhatikan',
                            'Kurangi tidur bebas hingga SJL nol',
                        ],
                        'correct_index' => 2,
                    ],
                ],
            ],
            11 => [
                'title' => 'Membaca Cerita di Balik Datamu',
                'media_type' => 'podcast',
                'media_url' => '/media/sessions/RIT_S11_PODCAST.mp3',
                'objective' => 'Menafsirkan indikator tidur secara berdampingan, memahami status data belum cukup, dan memisahkan pengamatan nyata dari dugaan sebab.',
                'key_message' => 'Angka di dashboard bukan nilai rapor atau skor tunggal; tujuan akhir program adalah keterampilan regulasi diri secara mandiri.',
                'action_prompt' => 'Latih membaca datamu secara berdampingan: tulis satu pengamatan objektif tentang durasi atau rutinitasmu minggu ini tanpa menyimpulkan sebab-akibat.',
                'estimated_minutes' => 8,
                'transcript_file' => 'RIT_S11_PODCAST_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Jika catatan tujuh malam baru berisi 4 hari berkewajiban dan 1 hari bebas, bagaimana status datanya?',
                        'options' => [
                            'Otomatis dihitung SJL nol',
                            'Data belum cukup, bukan berarti SJL nol dan tidak boleh diisi rekaan',
                            'Semua catatan minggu itu dihapus',
                            'Langsung dianggap sudah memenuhi syarat minimal',
                        ],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'Manakah contoh pengamatan nyata yang terpisah dari dugaan penyebab?',
                        'options' => [
                            'Durasi tidur hari kuliah meningkat dari 6 ke 7 jam pada minggu ini',
                            'Program ini pasti menyembuhkan seluruh masalah tidurku',
                            'Nilai SJL turun pasti hanya karena satu kebiasaan saja',
                            'Tidak perlu mencatat lagi karena minggu ini terasa cukup',
                        ],
                        'correct_index' => 0,
                    ],
                ],
            ],
            12 => [
                'title' => 'Ritmemu, Kendalimu',
                'media_type' => 'video',
                'media_url' => '/media/sessions/RIT_S12_ANIM_v01_720p.mp4',
                'objective' => 'Menyusun rencana pemeliharaan sampai T2 dan strategi kembali ke rutinitas tanpa dukungan aktif.',
                'key_message' => 'Pertahankan strategi yang membantu, siapkan alternatif dan pulih secara aman tanpa bergantung pada dukungan aktif.',
                'action_prompt' => 'Susun My Rhythm Maintenance Plan: target aman dua jenis hari, dua kebiasaan pendukung, dua Plan B, dan langkah pemulihan.',
                'estimated_minutes' => 6,
                'transcript_file' => 'RIT_S12_TRANSKRIP.txt',
                'quiz' => [
                    [
                        'question' => 'Setelah program selesai, strategi pemeliharaan terbaik?',
                        'options' => [
                            'Andalkan pengingat website',
                            'Pertahankan jadwal tanpa meninjau kewajiban',
                            'Rutinitas realistis, pemantauan, rencana hambatan',
                            'Mulai lagi hanya bila SJL naik',
                        ],
                        'correct_index' => 2,
                    ],
                    [
                        'question' => 'Rencana berisi target tidur dan bangun, tetapi tidak siap jika jadwal kuliah berubah. Apa yang kurang?',
                        'options' => [
                            'Strategi alternatif dan pemulihan rutinitas',
                            'Target bangun lebih pagi',
                            'Definisi kesehatan tidur',
                            'Target SJL nol segera',
                        ],
                        'correct_index' => 0,
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($sessions) {
            foreach ($sessions as $number => $spec) {
                $session = LearningSession::where('number', $number)->first();
                if (! $session) {
                    continue;
                }

                $updates = collect($spec)->except(['quiz', 'transcript_file'])->all();
                if (! empty($spec['transcript_file'])) {
                    $path = database_path('seeders/transcripts/'.$spec['transcript_file']);
                    if (is_file($path)) {
                        $updates['transcript'] = trim((string) file_get_contents($path));
                    }
                }

                $session->update($updates);

                if (isset($spec['quiz'])) {
                    $session->quizItems()->delete();
                    foreach ($spec['quiz'] as $i => $q) {
                        $session->quizItems()->create([
                            'order' => $i + 1,
                            'question' => $q['question'],
                            'options' => $q['options'],
                            'correct_index' => $q['correct_index'],
                        ]);
                    }
                }
            }
        });
    }
}
