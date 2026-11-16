<?php

return [
    'field_tambahan' => [
        'mata_kuliah'       => ['label' => 'Mata Kuliah', 'type' => 'text', 'placeholder' => 'mis. Kerja Praktik'],
        'kelas'             => ['label' => 'Kelas', 'type' => 'text', 'optional' => true],
        'dosen_pengampu'    => ['label' => 'Dosen Pengampu', 'type' => 'text', 'optional' => true],
        'lokasi_kegiatan'   => ['label' => 'Tempat Tujuan Observasi', 'type' => 'text', 'placeholder' => 'mis. SDN 1 Cirebon / Dinas Pendidikan Kota Cirebon'],
        'alamat_kegiatan'   => ['label' => 'Alamat Tujuan Observasi', 'type' => 'text', 'placeholder' => 'Alamat lengkap tempat tujuan'],
        'tanggal_mulai'     => ['label' => 'Tanggal Mulai', 'type' => 'date', 'optional' => true],
        'tanggal_selesai'   => ['label' => 'Tanggal Selesai', 'type' => 'date', 'optional' => true],
        'judul_kegiatan'    => ['label' => 'Judul Skripsi', 'type' => 'textarea', 'placeholder' => 'Tulis judul skripsi lengkap (Mendukung Bahasa Indonesia, English, dan aksara Arab)'],
        'judul_skripsi'     => ['label' => 'Judul Skripsi', 'type' => 'textarea', 'placeholder' => 'Tulis judul skripsi lengkap (Mendukung Bahasa Indonesia, English, dan aksara Arab)', 'optional' => true],
        'pembimbing_1'      => [
            'label' => 'Dosen Pembimbing I (Nama Lengkap dan Gelar)',
            'type' => 'text',
            'placeholder' => 'mis. Dr. H. Ahmad Khomaini Syafeie, S.Pd., M.Ag',
            'hint' => 'Tulis nama lengkap beserta gelar akademiknya.'
        ],
        'pembimbing_2'      => [
            'label' => 'Dosen Pembimbing II (Nama Lengkap dan Gelar)',
            'type' => 'text',
            'placeholder' => 'mis. Drs. H. Mahfud, M.Ag',
            'hint' => 'Tulis nama lengkap beserta gelar akademiknya.'
        ],
        'semester'          => ['label' => 'Semester', 'type' => 'select', 'options' => ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV']],
        'semester_jenis'    => ['label' => 'Semester Ganjil / Genap', 'type' => 'select', 'options' => ['Ganjil', 'Genap']],
        'nama_beasiswa'     => ['label' => 'Nama Beasiswa', 'type' => 'text', 'placeholder' => 'mis. Beasiswa Kerja'],
        'tanggal_munaqosah' => ['label' => 'Tanggal Sidang Munaqosah', 'type' => 'date'],
        'tanggal_yudisium'  => ['label' => 'Tanggal Sidang Yudisium', 'type' => 'date'],
    ],

    'layout_surat' => [
        'UMUM' => 'Umum (isi surat bisa diedit admin)',
        'BEASISWA' => 'Surat Rekomendasi Beasiswa',
        'KETERANGAN_LULUS' => 'Surat Keterangan Lulus',
        'IZIN_OBSERVASI' => 'Surat Izin Observasi',
        'SK_PEMBIMBING' => 'SK Penetapan Dosen Pembimbing Skripsi',
        'SK_CUTI' => 'SK Cuti Kuliah Mahasiswa S1',
        'SK_AKTIF' => 'SK Aktif Kuliah Setelah Cuti',
        'SK_MUTASI' => 'Surat Pengantar Mutasi Kuliah (Keluar)',
    ],

    'layout_butuh_biodata' => ['BEASISWA', 'KETERANGAN_LULUS'],

    'status_label' => [
        'DIAJUKAN' => 'Diajukan',
        'SEDANG_DIVERIFIKASI' => 'Sedang Diproses',
        'PERLU_REVISI' => 'Perlu Revisi',
        'DISETUJUI' => 'Disetujui',
        'PENOMORAN' => 'Disetujui',
        'SELESAI' => 'Selesai',
    ],

    'status_badge_class' => [
        'DIAJUKAN' => 'badge-diajukan',
        'SEDANG_DIVERIFIKASI' => 'badge-verifikasi',
        'PERLU_REVISI' => 'badge-revisi',
        'DISETUJUI' => 'badge-disetujui',
        'PENOMORAN' => 'badge-disetujui',
        'SELESAI' => 'badge-selesai',
    ],

    // Timeline 3 tahap: DIAJUKAN → DISETUJUI → SELESAI
    'status_flow' => ['DIAJUKAN', 'DISETUJUI', 'SELESAI'],

    'lampiran_threshold' => 8,

    'template_isi_default' => "Surat ini diterbitkan dalam rangka {keperluan} yang ditujukan kepada {tujuan_surat}. Kami menyampaikan bahwa mahasiswa yang bersangkutan terdaftar dan memiliki catatan akademik yang baik di institusi kami.\n\nDemikian surat ini dibuat untuk dapat dipergunakan sebagaimana mestinya.",

    'pejabat_default' => [
        'DEKAN' => [
            'nama' => 'Dr. H. Saifuddin, M.Ag',
            'nip' => '19720107 200312 1 001',
            'pangkat' => 'Lektor Kepala (IV/b)',
            'jabatan' => 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan',
            'alamat' => 'Jl. Perjuangan By Pass Sunyaragi Kota Cirebon',
            'email' => 'fitk@syekhnurjati.ac.id',
        ],
        'WADEK1' => [
            'nama' => 'Dr. Hj. Atikah Syamsi, M.Pd.I',
            'nip' => '19840413 201101 2 010',
            'pangkat' => '',
            'jabatan' => 'Wakil Dekan I Bidang Akademik',
            'alamat' => '',
            'email' => '',
        ],
    ],

    'kop_default' => [
        'nama' => "KEMENTERIAN AGAMA REPUBLIK INDONESIA\nUNIVERSITAS ISLAM NEGERI\nSIBER SYEKH NURJATI CIREBON\nFAKULTAS ILMU TARBIYAH DAN KEGURUAN",
        'alamat' => "Alamat: Jl. Perjuangan By Pass Sunyaragi Telp. (0231) 481264 Faks. (0231) 489926 Cirebon 45132\nWebsite: web.syekhnurjati.ac.id/fitk   E-mail: fitk@syekhnurjati.ac.id",
    ],

    'format_nomor_default' => 'B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}',
];
