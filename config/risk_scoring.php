<?php

return [
    'questions' => [
        ['id' => 1, 'text' => 'Kalau nilai investasi lo turun 20% dalam sebulan, reaksi lo?', 'options' => [
            ['label' => 'Langsung jual semua', 'score' => 1],
            ['label' => 'Jual sebagian', 'score' => 2],
            ['label' => 'Tahan, tunggu pulih', 'score' => 3],
            ['label' => 'Tambah investasi, harga lagi murah', 'score' => 4],
        ]],
        ['id' => 2, 'text' => 'Uang yang mau lo investasikan ini rencananya dipakai kapan?', 'options' => [
            ['label' => 'Kurang dari 1 tahun', 'score' => 1],
            ['label' => '1-3 tahun', 'score' => 2],
            ['label' => '3-5 tahun', 'score' => 3],
            ['label' => 'Lebih dari 5 tahun', 'score' => 4],
        ]],
        ['id' => 3, 'text' => 'Seberapa penting stabilitas nilai dibanding potensi return tinggi buat lo?', 'options' => [
            ['label' => 'Stabilitas jauh lebih penting', 'score' => 1],
            ['label' => 'Lebih condong ke stabilitas', 'score' => 2],
            ['label' => 'Lebih condong ke return tinggi', 'score' => 3],
            ['label' => 'Return tinggi jauh lebih penting', 'score' => 4],
        ]],
        ['id' => 4, 'text' => 'Pengalaman investasi lo sejauh ini?', 'options' => [
            ['label' => 'Belum pernah sama sekali', 'score' => 1],
            ['label' => 'Cuma nabung/deposito', 'score' => 2],
            ['label' => 'Pernah reksadana', 'score' => 3],
            ['label' => 'Pernah saham/instrumen lain', 'score' => 4],
        ]],
        ['id' => 5, 'text' => 'Kalau portofolio lo naik 15% dalam sebulan, reaksi lo?', 'options' => [
            ['label' => 'Langsung jual, ambil untung', 'score' => 1],
            ['label' => 'Jual sebagian', 'score' => 2],
            ['label' => 'Tahan semua', 'score' => 3],
            ['label' => 'Tambah investasi lagi', 'score' => 4],
        ]],
        ['id' => 6, 'text' => 'Berapa persen dari total tabungan lo yang rela lo taruh di investasi ini?', 'options' => [
            ['label' => 'Kurang dari 10%', 'score' => 1],
            ['label' => '10-25%', 'score' => 2],
            ['label' => '25-50%', 'score' => 3],
            ['label' => 'Lebih dari 50%', 'score' => 4],
        ]],
    ],
    'tiers' => [
        // total skor min 6 (6x1), max 24 (6x4)
        'konservatif' => ['min' => 6, 'max' => 11],
        'moderat'     => ['min' => 12, 'max' => 18],
        'agresif'     => ['min' => 19, 'max' => 24],
    ],
];
