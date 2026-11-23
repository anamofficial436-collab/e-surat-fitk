<?php

namespace App\Services;

use App\Models\Prodi;

/**
 * Service untuk standarisasi, pemformatan, dan pelengkap gelar Dosen Pembimbing Akademik (Dosen PA)
 * serta pejabat akademik di lingkungan FITK UIN Siber Syekh Nurjati Cirebon.
 */
class DosenService
{
    /**
     * Kamus pemetaan NIP Dosen ke Nama Lengkap bergelar resmi FITK UIN SSC.
     * Prioritas tertinggi karena NIP merupakan identitas unik dosen.
     */
    public const NIP_MAP = [
        // Dosen Tadris IPS
        '198103132011012008' => 'Dr. Euis Puspitasari, M.Pd.',
        '196503181992031003' => 'Drs. H. Toto Syatori Nasehudin, M.Pd.',

        // Dosen Informatika
        '197809012005011003' => 'Dr. Saluky, M.Kom.',
        '2025057801'         => 'Dr. Saluky, M.Kom.',
        '0411068705'         => 'Faiz Muqorrir Kaffah, M.T.',
        '0403079201'         => 'Lia Farhatuaini, M.Cs.',
        '197802142006041002' => 'Dr. M. Ali, M.Kom.',

        // Dosen Tadris Biologi
        '2014117201'         => 'Dr. Hj. Novianti Muspiroh, M.P.',
        '197109201999032001' => 'Dr. Kartimi, M.Pd.',

        // Dosen Pendidikan Agama Islam (PAI)
        '196807101994031003' => 'Dr. H. Ahmad Asmuni, M.A.',
        '198001012005011001' => 'Dr. H. Ahmad Kaprodi, M.Pd.',

        // Dosen Pendidikan Bahasa Arab (PBA)
        '197005121998031002' => 'Dr. H. Masri’an, M.Pd.I.',

        // Dosen Tadris Bahasa Inggris (TBI)
        '197204152000032001' => 'Dr. Hj. Huriyah, M.Pd.',

        // Dosen Tadris Matematika (TMAT)
        '197308252000031001' => 'Dr. Budi Manfaat, M.Si.',

        // Dosen Tadris Bahasa Indonesia (TBIN)
        '196901141995031002' => 'Dr. H. Suklani, M.Pd.',

        // Dosen Tadris Kimia (TKIM)
        '197410022001122001' => 'Dr. Hj. Rini Sispiyati, M.Pd.',

        // Dosen PGMI & Dekan FITK
        '197201072003121001' => 'Dr. H. Saifuddin, M.Ag.',

        // Dosen PIAUD
        '196605051993032001' => 'Dr. Hj. Erhamwilda, M.Pd.',

        // Dosen MPI
        '197209032003122002' => 'Dr. Hj. Septi Gumiandari, M.Ag.',

        // Dosen Matematika
        '197906102008011015' => 'Dr. Hendri Raharjo, M.Si.',

        // Wadek 1 FITK
        '198404132011012010' => 'Dr. Hj. Atikah Syamsi, M.Pd.I.',

        // Wadek 2 FITK
        '197406182001121001' => 'Dr. H. Ahmad Khomaini Syafeie, S.Pd., M.Ag.',

        // Wadek 3 FITK
        '196708241994031002' => 'Drs. H. Mahfud, M.Ag.',
    ];

    /**
     * Kamus pemetaan Nama Dosen (pencocokan kata kunci/nama mentah dari portal)
     * ke Nama Lengkap dengan gelar baku standar akademik.
     */
    public const NAME_MAP = [
        'EUIS PUSPITASARI'         => 'Dr. Euis Puspitasari, M.Pd.',
        'NOVIANTI MUSPIROH'        => 'Dr. Hj. Novianti Muspiroh, M.P.',
        'SALUKY'                   => 'Dr. Saluky, M.Kom.',
        'FAIZ MUQORRIR KAFFAH'     => 'Faiz Muqorrir Kaffah, M.T.',
        'LIA FARHATUAINI'          => 'Lia Farhatuaini, M.Cs.',
        'AHMAD ASMUNI'             => 'Dr. H. Ahmad Asmuni, M.A.',
        'MASRI\'AN'                => 'Dr. H. Masri’an, M.Pd.I.',
        'MASRIAN'                  => 'Dr. H. Masri’an, M.Pd.I.',
        'HURIYAH'                  => 'Dr. Hj. Huriyah, M.Pd.',
        'TOTO SYATORI NASEHUDIN'   => 'Drs. H. Toto Syatori Nasehudin, M.Pd.',
        'TOTO SYATORI'             => 'Drs. H. Toto Syatori Nasehudin, M.Pd.',
        'BUDI MANFAAT'             => 'Dr. Budi Manfaat, M.Si.',
        'KARTIMI'                  => 'Dr. Kartimi, M.Pd.',
        'SUKLANI'                  => 'Dr. H. Suklani, M.Pd.',
        'RINI SISPIYATI'           => 'Dr. Hj. Rini Sispiyati, M.Pd.',
        'SAIFUDDIN'                => 'Dr. H. Saifuddin, M.Ag.',
        'ERHAMWILDA'               => 'Dr. Hj. Erhamwilda, M.Pd.',
        'SEPTI GUMIANDARI'         => 'Dr. Hj. Septi Gumiandari, M.Ag.',
        'MUHAMMAD ALI'             => 'Dr. M. Ali, M.Kom.',
        'HENDRI RAHARJO'           => 'Dr. Hendri Raharjo, M.Si.',
        'ATIKAH SYAMSI'            => 'Dr. Hj. Atikah Syamsi, M.Pd.I.',
        'AHMAD KHOMAINI SYAFEIE'   => 'Dr. H. Ahmad Khomaini Syafeie, S.Pd., M.Ag.',
        'MAHFUD'                   => 'Drs. H. Mahfud, M.Ag.',
    ];

    /**
     * Format dan rapikan nama dosen beserta gelarnya.
     *
     * @param string|null $nama Nama dosen mentah atau bergelar
     * @param string|null $nip NIP dosen (opsional, sebagai pencocokan paling akurat)
     * @param string|null $gelarDepan Gelar depan terpisah dari API (jika ada)
     * @param string|null $gelarBelakang Gelar belakang terpisah dari API (jika ada)
     * @return string Nama dosen bergelar yang rapi
     */
    public static function formatNamaGelar(
        ?string $nama,
        ?string $nip = null,
        ?string $gelarDepan = null,
        ?string $gelarBelakang = null
    ): string {
        $cleanNip = !empty($nip) ? trim(preg_replace('/[^0-9a-zA-Z]/', '', (string)$nip)) : null;

        // 1. Jika ada field gelar terpisah yang dikirim dari API, gabungkan terlebih dahulu
        if (!empty($gelarDepan) || !empty($gelarBelakang)) {
            $nama = self::combineNamaGelar($gelarDepan, $nama, $gelarBelakang);
        }

        if (empty($nama)) {
            // Jika nama kosong tetapi NIP ada di kamus
            if (!empty($cleanNip) && isset(self::NIP_MAP[$cleanNip])) {
                return self::NIP_MAP[$cleanNip];
            }
            return '-';
        }

        // Bersihkan spasi berlebih dan koma di awal/akhir
        $cleanNama = trim((string)$nama);
        $cleanNama = rtrim($cleanNama, ',; ');
        $cleanNama = ltrim($cleanNama, ',; ');

        // 2. Pencarian akurat berdasarkan NIP di Kamus Dosen FITK
        if (!empty($cleanNip) && isset(self::NIP_MAP[$cleanNip])) {
            return self::NIP_MAP[$cleanNip];
        }

        // 2b. Cari kecocokan NIP dari tabel Prodi (Kaprodi) jika ada
        if (!empty($cleanNip)) {
            try {
                $prodi = Prodi::where('nip_kaprodi', $cleanNip)
                    ->orWhere('nip_kaprodi', 'like', "%{$cleanNip}%")
                    ->first();
                $kaprodiNamaRaw = $prodi ? ($prodi->getRawOriginal('nama_kaprodi') ?? $prodi->nama_kaprodi) : null;
                if (!empty($kaprodiNamaRaw)) {
                    return trim($kaprodiNamaRaw);
                }
            } catch (\Throwable) {
                // Abaikan jika query database gagal
            }
        }

        // 3. Pencarian berdasarkan Nama di Kamus Dosen FITK
        $upperNama = strtoupper($cleanNama);
        // Hapus tanda baca titik & koma sementara untuk pencocokan nama
        $normalizedNameSearch = trim(preg_replace('/[^A-Z\s]/', '', $upperNama));

        foreach (self::NAME_MAP as $searchKey => $fullTitle) {
            if ($searchKey === $normalizedNameSearch || stripos($cleanNama, $searchKey) !== false) {
                return $fullTitle;
            }
        }

        // 3b. Cari kecocokan Nama dari tabel Prodi (Kaprodi)
        try {
            $prodis = Prodi::whereNotNull('nama_kaprodi')->get();
            foreach ($prodis as $p) {
                $pNama = $p->getRawOriginal('nama_kaprodi') ?? $p->nama_kaprodi;
                if (!empty($pNama)) {
                    $normP = trim(preg_replace('/[^A-Z\s]/', '', strtoupper($pNama)));
                    if ($normP === $normalizedNameSearch || stripos($normP, $normalizedNameSearch) !== false || stripos($normalizedNameSearch, $normP) !== false) {
                        return trim($pNama);
                    }
                }
            }
        } catch (\Throwable) {
            // Abaikan jika query database gagal
        }

        // 4. Periksa apakah nama sudah memiliki gelar terpasang (misal "Dr. ...", "..., M.Kom", dsb)
        $hasGelar = self::detectGelar($cleanNama);

        if ($hasGelar) {
            return self::normalizeExistingTitles($cleanNama);
        }

        // 5. Fallback cerdas: Jika nama polos tanpa gelar dan tidak terdaftar di kamus
        // Rapikan kapitalisasi dari ALL-CAPS menjadi Title Case yang pantas
        return self::toTitleCaseWithExceptions($cleanNama);
    }

    /**
     * Menggabungkan gelar depan, nama inti, dan gelar belakang dengan format tanda baca baku.
     */
    public static function combineNamaGelar(?string $gelarDepan, ?string $nama, ?string $gelarBelakang): string
    {
        $gelarDepan = trim((string)$gelarDepan);
        $nama       = trim((string)$nama);
        $gelarBelakang = trim((string)$gelarBelakang);

        $namaInti = self::toTitleCaseWithExceptions(rtrim($nama, ', '));

        $result = '';

        if (!empty($gelarDepan)) {
            // Standarisasi gelar depan (Dr., Prof., Drs., Dra., H., Hj.)
            $gelarDepanFormatted = self::standardizeGelarDepan($gelarDepan);
            $result .= $gelarDepanFormatted . ' ';
        }

        $result .= $namaInti;

        if (!empty($gelarBelakang)) {
            $gelarBelakangFormatted = self::standardizeGelarBelakang($gelarBelakang);
            $result .= ', ' . $gelarBelakangFormatted;
        }

        return trim($result);
    }

    /**
     * Deteksi apakah nama sudah mengandung gelar akademik/keagamaan.
     */
    public static function detectGelar(string $nama): bool
    {
        $patterns = [
            '/\b(Dr|Prof|Drs|Dra|Ir|H|Hj|K\.?H|KH)\b/i',
            '/\b(S\.?Pd|S\.?Kom|S\.?Si|S\.?Ag|S\.?E|S\.?H|S\.?T|S\.?Sos|S\.?Ked|S\.?Hum|S\.?Psi|S\.?Pd\.?I)\b/i',
            '/\b(M\.?Pd|M\.?Kom|M\.?Si|M\.?A|M\.?P|M\.?T|M\.?Cs|M\.?Ag|M\.?M|M\.?Sc|M\.?Sos|M\.?Hum|M\.?Eng|M\.?Kn|M\.?Pd\.?I|M\.?Fil\.?I)\b/i',
            '/\b(Ph\.?D|Ed\.?D)\b/i',
            '/,\s*[A-Za-z\.]+/', // Pola nama diikuti koma dan singkatan gelar
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $nama)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Standarisasi tanda baca gelar yang sudah ada di dalam nama string.
     */
    protected static function normalizeExistingTitles(string $nama): string
    {
        // 1. Pisahkan nama dan gelar belakang jika ada koma
        $parts = explode(',', $nama, 2);
        $frontAndName = trim($parts[0]);
        $backTitles   = isset($parts[1]) ? trim($parts[1]) : '';

        // Jika tidak ada koma, deteksi apakah kata-kata di akhir merupakan gelar belakang
        if (empty($backTitles)) {
            $words = preg_split('/\s+/', $frontAndName);
            $extractedBack = [];
            while (count($words) > 1) {
                $lastWord = end($words);
                $cleanLast = rtrim($lastWord, '.,;');
                if (preg_match('/^(M\.?Pd|M\.?Kom|M\.?Si|M\.?A|M\.?P|M\.?T|M\.?Cs|M\.?Ag|M\.?M|M\.?Sc|M\.?Hum|M\.?Eng|M\.?Kn|M\.?Pd\.?I|S\.?Pd|S\.?Kom|S\.?Si|S\.?Ag|S\.?E|S\.?H|S\.?T|S\.?Sos|S\.?Hum|S\.?Psi|S\.?Pd\.?I|Ph\.?D|Ed\.?D)$/i', $cleanLast)) {
                    array_unshift($extractedBack, array_pop($words));
                } else {
                    break;
                }
            }
            if (!empty($extractedBack)) {
                $frontAndName = implode(' ', $words);
                $backTitles   = implode(', ', $extractedBack);
            }
        }

        // 2. Deteksi gelar depan pada bagian depan (Dr., Prof., Drs., Dra., H., Hj., K.H., Ir.)
        $gelarDepanFound = [];
        $words = preg_split('/\s+/', $frontAndName);
        $coreNameWords = [];

        foreach ($words as $word) {
            $cleanWord = rtrim($word, '.');
            if (preg_match('/^(Dr|Prof|Drs|Dra|Ir|H|Hj|KH|K\.H)$/i', $cleanWord)) {
                $gelarDepanFound[] = self::standardizeGelarDepan($cleanWord);
            } else {
                $coreNameWords[] = $word;
            }
        }

        $coreName = implode(' ', $coreNameWords);
        $coreName = self::toTitleCaseWithExceptions($coreName);

        // Satukan kembali nama depan
        $reconstructed = '';
        if (!empty($gelarDepanFound)) {
            $reconstructed .= implode(' ', $gelarDepanFound) . ' ';
        }
        $reconstructed .= $coreName;

        // 3. Rapikan gelar belakang jika ada
        if (!empty($backTitles)) {
            $normalizedBack = self::standardizeGelarBelakang($backTitles);
            $reconstructed .= ', ' . $normalizedBack;
        }

        return trim($reconstructed);
    }

    /**
     * Standarisasi gelar depan (Dr., Drs., Dra., Prof., H., Hj., Ir.)
     */
    protected static function standardizeGelarDepan(string $gelar): string
    {
        $gelar = trim($gelar, '. ');
        $map = [
            'DR'   => 'Dr.',
            'DRS'  => 'Drs.',
            'DRA'  => 'Dra.',
            'PROF' => 'Prof.',
            'H'    => 'H.',
            'HJ'   => 'Hj.',
            'IR'   => 'Ir.',
            'KH'   => 'K.H.',
        ];

        $upper = strtoupper($gelar);
        return $map[$upper] ?? (ucfirst(strtolower($gelar)) . '.');
    }

    /**
     * Standarisasi gelar belakang (M.Kom., M.Pd., M.T., M.Cs., M.A., dll.)
     */
    protected static function standardizeGelarBelakang(string $gelar): string
    {
        // Bersihkan koma spasi berlebih
        $items = array_map('trim', explode(',', $gelar));
        $fixedItems = [];

        $titleReplacements = [
            '/\bM\s*\.?\s*CS\b/i'      => 'M.Cs.',
            '/\bM\s*\.?\s*KOM\b/i'     => 'M.Kom.',
            '/\bM\s*\.?\s*PD\s*\.?\s*I\b/i' => 'M.Pd.I.',
            '/\bM\s*\.?\s*PD\b/i'      => 'M.Pd.',
            '/\bM\s*\.?\s*T\b/i'       => 'M.T.',
            '/\bMT\b/'                 => 'M.T.',
            '/\bM\s*\.?\s*SI\b/i'      => 'M.Si.',
            '/\bM\s*\.?\s*A\b/i'       => 'M.A.',
            '/\bM\s*\.?\s*P\b/i'       => 'M.P.',
            '/\bM\s*\.?\s*AG\b/i'      => 'M.Ag.',
            '/\bM\s*\.?\s*M\b/i'       => 'M.M.',
            '/\bM\s*\.?\s*SC\b/i'      => 'M.Sc.',
            '/\bM\s*\.?\s*HUM\b/i'     => 'M.Hum.',
            '/\bM\s*\.?\s*ENG\b/i'     => 'M.Eng.',
            '/\bM\s*\.?\s*KN\b/i'      => 'M.Kn.',
            '/\bS\s*\.?\s*PD\s*\.?\s*I\b/i' => 'S.Pd.I.',
            '/\bS\s*\.?\s*PD\b/i'      => 'S.Pd.',
            '/\bS\s*\.?\s*KOM\b/i'     => 'S.Kom.',
            '/\bS\s*\.?\s*T\b/i'       => 'S.T.',
            '/\bS\s*\.?\s*SI\b/i'      => 'S.Si.',
            '/\bS\s*\.?\s*AG\b/i'      => 'S.Ag.',
            '/\bS\s*\.?\s*E\b/i'       => 'S.E.',
            '/\bS\s*\.?\s*H\b/i'       => 'S.H.',
            '/\bS\s*\.?\s*SOS\b/i'     => 'S.Sos.',
            '/\bS\s*\.?\s*HUM\b/i'     => 'S.Hum.',
            '/\bS\s*\.?\s*PSI\b/i'     => 'S.Psi.',
            '/\bPH\s*\.?\s*D\b/i'      => 'Ph.D.',
        ];

        foreach ($items as $item) {
            if (empty($item)) {
                continue;
            }
            $cleanItem = $item;
            foreach ($titleReplacements as $regex => $replacement) {
                if (preg_match($regex, $cleanItem)) {
                    $cleanItem = preg_replace($regex, $replacement, $cleanItem);
                    break;
                }
            }
            // Pastikan gelar diakhiri tepat satu tanda titik
            $cleanItem = rtrim($cleanItem, '.') . '.';
            $fixedItems[] = $cleanItem;
        }

        return implode(', ', $fixedItems);
    }

    /**
     * Konversi teks nama ke Title Case dengan tetap memperhatikan tanda petik & huruf Arab-Latin.
     */
    protected static function toTitleCaseWithExceptions(string $string): string
    {
        $words = explode(' ', strtolower(trim($string)));
        $capitalizedWords = array_map(function ($word) {
            // Tangani nama seperti Masri'an, Ma'ruf
            if (str_contains($word, "'") || str_contains($word, "’")) {
                $subParts = preg_split("/(['’])/", $word, -1, PREG_SPLIT_DELIM_CAPTURE);
                $capitalizedSub = '';
                foreach ($subParts as $sub) {
                    if ($sub === "'" || $sub === "’") {
                        $capitalizedSub .= $sub;
                    } else {
                        $capitalizedSub .= ucfirst($sub);
                    }
                }
                return $capitalizedSub;
            }
            return ucfirst($word);
        }, $words);

        return implode(' ', $capitalizedWords);
    }
}
