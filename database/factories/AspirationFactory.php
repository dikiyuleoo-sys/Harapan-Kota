<?php

namespace Database\Factories;

use App\Models\Aspiration;
use Illuminate\Database\Eloquent\Factories\Factory;

class AspirationFactory extends Factory
{
    protected $model = Aspiration::class;

    public function definition(): array
    {
        // Kumpulan data laporan realistis berdasarkan kategori
        $data = [
            'Fasilitas Umum' => [
                ['title' => 'Lampu jalan padam di Jl. Merdeka', 'content' => 'Sudah seminggu lampu jalan di area ini padam, sangat berbahaya saat malam hari.'],
                ['title' => 'Lubang jalan besar di depan pasar', 'content' => 'Ada lubang cukup dalam di tengah jalan yang sering membuat pengendara motor terjatuh.'],
                ['title' => 'Taman kota kurang terawat', 'content' => 'Banyak bangku taman yang rusak dan tanaman yang sudah layu, mohon perhatiannya.'],
            ],
            'Lingkungan' => [
                ['title' => 'Penumpukan sampah di pinggir sungai', 'content' => 'Warga sering membuang sampah sembarangan di bantaran sungai, baunya sangat menyengat.'],
                ['title' => 'Saluran drainase tersumbat', 'content' => 'Setiap hujan deras, jalanan selalu banjir karena saluran air penuh sampah plastik.'],
                ['title' => 'Polusi asap dari pembakaran lahan', 'content' => 'Masih ada warga yang membakar sampah dalam skala besar yang mengganggu pernapasan.'],
            ],
            'Transportasi' => [
                ['title' => 'Kurangnya armada bus kota saat jam kerja', 'content' => 'Bus selalu penuh sesak setiap jam 7 pagi dan 5 sore, mohon penambahan armada.'],
                ['title' => 'Halte bus banyak yang coret-coret', 'content' => 'Kondisi halte sangat memprihatinkan karena vandalisme dan atap yang bocor.'],
                ['title' => 'Angkutan umum berhenti sembarangan', 'content' => 'Sopir angkot sering ngetem di tikungan jalan sehingga menyebabkan kemacetan.'],
            ],
            'Keamanan' => [
                ['title' => 'Maraknya aksi pencurian motor', 'content' => 'Dalam sebulan terakhir sudah terjadi 3 kali kehilangan motor di lingkungan RT 05.'],
                ['title' => 'Perlu penambahan CCTV di gang sepi', 'content' => 'Untuk mencegah aksi kriminalitas, mohon bantuan pemasangan CCTV di titik rawan.'],
                ['title' => 'Sering ada balap liar malam minggu', 'content' => 'Sekelompok remaja sering balapan di jalan utama pukul 01.00 dini hari, sangat bising.'],
            ],
        ];

        $category = $this->faker->randomElement(array_keys($data));
        $report = $this->faker->randomElement($data[$category]);

        return [
            'title' => $report['title'],
            'category' => $category,
            'content' => $report['content'],
            'pin' => '1234', // PIN default untuk testing
            'support_count' => $this->faker->numberBetween(0, 500), // Skor dukungan acak
            'image' => 'https://picsum.photos/seed/' . $this->faker->uuid . '/800/600', // Gambar random dari internet
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}