<?php

namespace App\Support;

use App\Models\SiteSetting;

/** Pengelolaan konten, profil founder, foto, dan kendali publikasi halaman Tentang. */
class AboutContent
{
    public const MEDIA_PREFIX = 'about-media/';

    /** @return array<string, string> */
    public static function sectionLabels(): array
    {
        return [
            'hero' => '01 / Hero (Kenali ritmemu)',
            'program' => '02 / Who We Are (Profil program)',
            'identity' => '03 / Behind the Name & Symbol',
            'change' => '04 / The Change We Seek (ditahan saat Mode Research)',
            'science' => '05 / Built on Science',
            'founder' => '06 / The Person Behind the Idea',
            'note' => '07 / Founder’s Note (ditahan saat Mode Research)',
            'closing' => '08 / Penutup & kontak resmi',
        ];
    }

    /** @return array<string, string> */
    public static function defaults(): array
    {
        return [
            'about_mode' => config('ritnova.about.mode', 'brand'),
            'about_show_acknowledgements' => config('ritnova.about.show_acknowledgements', false) ? '1' : '0',
            'about_acknowledgements_text' => 'RITNOVA berkembang dalam proses penelitian akademik yang melibatkan penelaahan ilmiah serta dukungan pengembangan teknis. Kontribusi pembimbing, penelaah, dan kolaborator merupakan bagian penting dalam penyempurnaan program.',

            'about_hero_title' => "Kenali ritmemu.\nSelaraskan harimu.",
            'about_hero_subtitle' => 'Ilmu pengetahuan untuk memahami ritme kehidupan manusia.',

            'about_program_title' => 'Science, technology, and the rhythm of human life.',
            'about_program_photo' => 'images/orbit-sirkadian-manusia-teknologi.jpg',
            'about_program_body' => implode("\n\n", [
                'RITNOVA merupakan inisiatif kesehatan digital yang berangkat dari ketertarikan terhadap hubungan antara ritme biologis, perilaku manusia, dan dinamika kehidupan sosial.',
                'Dikembangkan melalui pendekatan ilmu promosi kesehatan, ilmu perilaku, kesehatan sirkadian, dan teknologi digital, RITNOVA berupaya mendekatkan pemahaman ilmiah mengenai kesehatan tidur dengan kehidupan sehari-hari.',
                'Melalui edukasi multimedia, pemantauan mandiri, penetapan sasaran, dan refleksi perilaku, RITNOVA dirancang untuk membantu individu mengenali ritme dirinya, memahami berbagai hambatan, dan mengembangkan kebiasaan tidur yang lebih sehat.',
                'RITNOVA saat ini dikembangkan dalam konteks penelitian magister ilmu kesehatan masyarakat di Universitas Hasanuddin, dengan fokus pada pengelolaan social jetlag di kalangan mahasiswa.',
            ]),

            'about_founder_name' => config('ritnova.about.founder.name', 'Syabil Gema Syuhada, S.K.M.'),
            'about_founder_role' => config('ritnova.about.founder.role', 'Founder & Research Initiator'),
            'about_founder_focus' => config('ritnova.about.founder.focus', 'Public Health · Behavioral Science · Sleep & Circadian Health'),
            'about_founder_affiliation' => config('ritnova.about.founder.affiliation', 'Universitas Hasanuddin, Indonesia'),
            'about_founder_bio' => implode("\n\n", [
                'Syabil Gema Syuhada merupakan mahasiswa Magister Ilmu Kesehatan Masyarakat di Universitas Hasanuddin dengan latar belakang keilmuan promosi kesehatan.',
                'Ketertarikannya berpusat pada perilaku manusia, kesehatan tidur, serta bagaimana ilmu pengetahuan dan teknologi dapat mendukung perubahan dalam kehidupan sehari-hari.',
                'Perjalanan penelitiannya mengenai social jetlag bermula sejak pendidikan sarjana di Universitas Muslim Indonesia. Ketertarikan tersebut kemudian berkembang dari eksplorasi media edukasi kesehatan menuju pemahaman yang lebih mendalam mengenai perubahan perilaku dan kesehatan sirkadian.',
                'RITNOVA diinisiasi sebagai bagian dari kesinambungan perjalanan ilmiah tersebut, dengan harapan dapat mendekatkan pemahaman tentang kesehatan tidur kepada kehidupan manusia secara lebih personal dan bermakna.',
            ]),
            'about_founder_linkedin' => (string) (config('ritnova.about.founder.links.LinkedIn') ?? ''),
            'about_founder_scholar' => (string) (config('ritnova.about.founder.links.Google Scholar') ?? ''),
            'about_founder_researchgate' => (string) (config('ritnova.about.founder.links.ResearchGate') ?? ''),
            'about_founder_photo' => (string) (config('ritnova.about.founder.photo') ?? 'images/syabil-gema-syuhada.jpg'),

            'about_note_title' => 'The Science of the Overlooked',
            'about_note_subtitle' => 'A personal reflection on why RITNOVA began.',
            'about_note_photo' => 'images/syabil-founders-note.jpg',
            'about_note_body' => implode("\n\n", [
                'Ada sesuatu yang menarik dari kehidupan manusia. Semakin akrab kita dengan suatu hal, terkadang semakin jarang kita mempertanyakan maknanya.',
                'Tidur adalah salah satunya.',
                'Selama mempelajari ilmu kesehatan masyarakat, saya banyak belajar tentang bagaimana pilihan makanan, aktivitas fisik, lingkungan, dan berbagai kebiasaan membentuk kesehatan manusia. Kita belajar memahami apa yang perlu dikonsumsi, apa yang perlu dibatasi, dan bagaimana berbagai faktor risiko penyakit dapat dicegah.',
                'Namun, perhatian saya perlahan tertuju pada bagian lain dari kehidupan yang terasa begitu alamiah, begitu dekat, tetapi sering kali diterima sebagaimana adanya.',
                'Barangkali karena tidur merupakan proses biologis yang berlangsung setiap hari, kita terbiasa menganggapnya sebagai sesuatu yang sudah dipahami. Selama kita dapat tertidur dan kembali terbangun, seolah tidak banyak hal yang perlu dipertanyakan.',
                'Semakin saya mempelajarinya, semakin saya menyadari bahwa tidur tidak sesederhana itu.',
                'Di dalamnya terdapat ritme biologis yang bekerja tanpa selalu kita sadari, sementara di luar diri kita terdapat kehidupan sosial dengan segala tuntutan waktunya. Keduanya tidak selalu berjalan selaras. Di antara keduanya, terdapat manusia yang berusaha memenuhi tanggung jawab, membangun kebiasaan, dan menyesuaikan diri dengan kehidupan yang terus berubah.',
                'Hal tersebut membawa saya pada sebuah pertanyaan: mengapa kita begitu memperhatikan bagaimana manusia menjalani kehidupannya ketika terjaga, tetapi belum tentu memberikan perhatian yang sama terhadap bagaimana tubuhnya menjalani waktu untuk beristirahat?',
                'Ketertarikan ini kemudian berkembang melalui perjalanan penelitian saya mengenai kesehatan tidur dan social jetlag. Dari sana, saya mulai memahami bahwa persoalan kesehatan tidur tidak hanya berkaitan dengan proses biologis, tetapi juga dengan perilaku, lingkungan, dan kemampuan seseorang untuk melakukan perubahan di tengah realitas kehidupannya.',
                'RITNOVA lahir sebagai bagian dari perjalanan tersebut.',
                'Melalui pendekatan ilmu perilaku, kesehatan sirkadian, promosi kesehatan, dan teknologi digital, RITNOVA dikembangkan sebagai sebuah upaya untuk membantu manusia lebih memahami ritme kehidupannya dan membangun perubahan yang dapat dijalani secara berkelanjutan.',
                'Saya tidak memulainya karena telah memiliki seluruh jawaban. Justru karena masih banyak hal yang ingin saya pahami.',
                'Bagi saya, ilmu pengetahuan tidak selalu harus bermula dari sesuatu yang luar biasa. Terkadang, ia berawal dari keberanian untuk melihat kembali sesuatu yang selama ini dianggap biasa, dengan cara yang sedikit berbeda.',
                'Dan mungkin, memahami kehidupan yang lebih sehat dapat dimulai dari memahami kembali bagaimana kita beristirahat.',
            ]),

            'about_closing_title' => 'A New Understanding of Rhythm.',
            'about_closing_body' => 'RITNOVA berangkat dari rasa ingin tahu terhadap sesuatu yang selama ini terasa biasa, dengan harapan dapat mendekatkan pemahaman mengenai kesehatan tidur pada kehidupan sehari-hari.',
        ];
    }

    /** @return array<string, string> */
    public static function current(): array
    {
        $defaults = self::defaults();
        foreach (array_keys(self::sectionLabels()) as $section) {
            $defaults['about_section_'.$section] = config('ritnova.about.sections.'.$section, 'published');
        }

        $stored = SiteSetting::where('key', 'like', 'about_%')->pluck('value', 'key')->all();

        $merged = [];
        foreach ($defaults as $key => $fallback) {
            $val = $stored[$key] ?? null;
            $merged[$key] = ($val !== null && trim((string) $val) !== '') ? (string) $val : (string) $fallback;
        }

        // Untuk tautan sosial/akademik, nilai kosong di DB tetap dianggap kosong (tidak fallback ke env).
        foreach (['about_founder_linkedin', 'about_founder_scholar', 'about_founder_researchgate'] as $linkKey) {
            if (array_key_exists($linkKey, $stored)) {
                $merged[$linkKey] = trim((string) ($stored[$linkKey] ?? ''));
            }
        }

        return $merged;
    }

    /** @return array<string, bool> */
    public static function visibleSections(array $data): array
    {
        $isResearch = ($data['about_mode'] ?? 'brand') === 'research';
        $visible = [];

        foreach (array_keys(self::sectionLabels()) as $section) {
            $status = $data['about_section_'.$section] ?? 'published';
            $isPublished = $status === 'published';
            if ($isResearch && in_array($section, ['change', 'note'], true)) {
                $isPublished = false;
            }
            $visible[$section] = $isPublished;
        }

        return $visible;
    }

    /** Memecah teks multi-paragraf menjadi daftar paragraf bersih. */
    /** @return list<string> */
    public static function paragraphs(string $text): array
    {
        return collect(preg_split('/\R{2,}/', trim($text)) ?: [])
            ->map(fn (string $p) => trim($p))
            ->filter()
            ->values()
            ->all();
    }

    /** Mengubah path tersimpan menjadi URL publik yang aman (tanpa bergantung pada storage:link). */
    public static function photoUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, self::MEDIA_PREFIX)) {
            $file = basename(substr($path, strlen(self::MEDIA_PREFIX)));

            return route('about.media', ['file' => $file]);
        }

        return asset($path);
    }
}
