<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wisata;

class WisataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Wisata::create([
            'nama' => 'Pantai Kuta Bali',
            'deskripsi' => 'Pantai yang terkenal dengan sunset yang indah dan ombak yang cocok untuk surfing. Lokasi wisata yang wajib dikunjungi di Bali.',
            'gambar' => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?ixlib=rb-4.0.3&w=500&q=80',
            'harga_dewasa' => 25000.00,
            'harga_anak' => 15000.00
        ]);

        Wisata::create([
            'nama' => 'Candi Borobudur',
            'deskripsi' => 'Candi Buddha terbesar di dunia yang merupakan warisan dunia UNESCO. Tempat yang sempurna untuk mempelajari sejarah dan budaya Indonesia.',
            'gambar' => 'https://images.unsplash.com/photo-1588312578101-cacee14bb0ab?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MXxzZWFyY2h8MXx8Y2FuZGklMjBib3JvYnVkdXJ8fDB8fHx8MTYyNjYyNzcwMQ&ixlib=rb-1.2.1&q=80&w=1080',
            'harga_dewasa' => 50000.00,
            'harga_anak' => 25000.00
        ]);

        Wisata::create([
            'nama' => 'Raja Ampat Papua',
            'deskripsi' => 'Surga bawah laut dengan keanekaragaman hayati laut terkaya di dunia. Destinasi diving terbaik untuk melihat keindahan terumbu karang.',
            'gambar' => 'https://images.unsplash.com/photo-1583212292454-1fe6229603b7?ixlib=rb-4.0.3&w=500&q=80',
            'harga_dewasa' => 150000.00,
            'harga_anak' => 75000.00
        ]);
    }
}
