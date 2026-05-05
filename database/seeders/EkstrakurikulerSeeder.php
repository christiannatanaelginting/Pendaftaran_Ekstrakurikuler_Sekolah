<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ekstrakurikuler;

class EkstrakurikulerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Ilmiah dan Keterampilan
            [
                'nama' => 'Pramuka',
                'deskripsi' => 'Program pengembangan karakter dan kepemimpinan melalui kegiatan alam terbuka.',
                'jadwal' => 'Senin-Jumat',
                'kuota' => 30,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'pemula',
            ],
            [
                'nama' => 'Arabic Club',
                'deskripsi' => 'Arabic Club.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 20,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'menengah',
            ],
            [
                'nama' => 'English Club',
                'deskripsi' => 'Memperdalam bahasa Inggris melalui percakapan, penulisan, dan pemahaman teks.',
                'jadwal' => 'Rabu-Jumat',
                'kuota' => 15,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'lanjutan',
            ],
            [
                'nama' => 'MIPA Club',
                'deskripsi' => 'MIPA Club.',
                'jadwal' => 'Senin-Rabu',
                'kuota' => 25,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'pemula',
            ],
            [
                'nama' => 'Pidato 3 Bahasa',
                'deskripsi' => 'Belajar seni berpidato dalam tiga bahasa: Arab, Inggris, dan Indonesia.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 18,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'menengah',
            ],
            [
                'nama' => 'Kitab Kuning',
                'deskripsi' => 'Belajar kitab kuning dan pemahaman teks-teks klasik.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 18,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'menengah',
            ],
            [
                'nama' => 'Organisasi Santri OPPDA / OPDYGA',
                'deskripsi' => 'Organisasi Santri OPPDA / OPDYGA.',
                'jadwal' => 'Rabu-Jumat',
                'kuota' => 22,
                'kategori' => 'Ilmiah dan Keterampilan',
                'level' => 'pemula',
            ],

            // Olahraga
            [
                'nama' => 'Pencak Silat',
                'deskripsi' => 'Bela diri tradisional Indonesia dengan filosofi dan nilai-nilai keislaman yang kuat.',
                'jadwal' => 'Senin-Jumat',
                'kuota' => 30,
                'kategori' => 'olahraga',
                'level' => 'pemula',
            ],
            [
                'nama' => 'Bola Kaki',
                'deskripsi' => 'Olahraga bola kaki dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 24,
                'kategori' => 'olahraga',
                'level' => 'menengah',
            ],
            [
                'nama' => 'Futsal',
                'deskripsi' => 'Olahraga futsal dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Rabu-Sabtu',
                'kuota' => 20,
                'kategori' => 'olahraga',
                'level' => 'lanjutan',
            ],
            [
                'nama' => 'Basket',
                'deskripsi' => 'Olahraga basket dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Senin-Rabu',
                'kuota' => 16,
                'kategori' => 'Olahraga',
                'level' => 'pemula',
            ],
            [
                'nama' => 'Volleyball',
                'deskripsi' => 'Olahraga volleyball dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 20,
                'kategori' => 'Olahraga',
                'level' => 'menengah',
            ],
            [
                'nama' => 'Badminton',
                'deskripsi' => 'Olahraga badminton dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Rabu-Jumat',
                'kuota' => 12,
                'kategori' => 'Olahraga',
                'level' => 'lanjutan',
            ],
            [
                'nama' => 'Tenis Meja',
                'deskripsi' => 'Olahraga tenis meja dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Senin-Jumat',
                'kuota' => 35,
                'kategori' => 'Olahraga',
                'level' => 'pemula',
            ],
            [
                'nama' => 'Panahan',
                'deskripsi' => 'Olahraga panahan dengan pelatihan teknik dan strategi, serta persiapan kompetisi.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 28,
                'kategori' => 'Olahraga',
                'level' => 'menengah',
            ],

            // Seni
            [
                'nama' => "Tahfidz Qur'an",
                'deskripsi' => 'Meningkatkan kemampuan membaca, memahami, dan menghayati isi Al-Quran.',
                'jadwal' => 'Rabu-Jumat',
                'kuota' => 15,
                'kategori' => 'Seni',
                'level' => 'lanjutan',
            ],
            [
                'nama' => 'Qori',
                'deskripsi' => "Pelatihan dasar membaca Al-Qur'an untuk santri baru dengan pendekatan praktis dan interaktif.",
                'jadwal' => 'Senin-Rabu',
                'kuota' => 40,
                'kategori' => 'Seni',
                'level' => 'pemula',
            ],
            [
                'nama' => 'Hadroh',
                'deskripsi' => 'Mengasah keterampilan hadroh tingkat lanjut untuk santri berpengalaman.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 25,
                'kategori' => 'Seni',
                'level' => 'menengah',
            ],
            [
                'nama' => 'Kaligrafi',
                'deskripsi' => 'Kajian mendalam tentang seni kaligrafi dalam perspektif Islam.',
                'jadwal' => 'Jumat',
                'kuota' => 10,
                'kategori' => 'Seni',
                'level' => 'lanjutan',
            ],
            [
                'nama' => 'Drumband',
                'deskripsi' => 'Mengasah keterampilan drumband tingkat lanjut untuk santri berpengalaman.',
                'jadwal' => 'Selasa-Kamis',
                'kuota' => 25,
                'kategori' => 'Seni',
                'level' => 'menengah',
            ],
        ];

        foreach ($data as $ekskul) {
            Ekstrakurikuler::create($ekskul);
        }
    }
}
