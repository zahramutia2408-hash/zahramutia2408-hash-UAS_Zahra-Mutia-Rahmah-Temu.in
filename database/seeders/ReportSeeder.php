<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;
use App\Models\Category;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil dua akun pengguna untuk data contoh
        $users = User::orderBy('id')->take(2)->get();

        if ($users->count() < 2) {
            $this->command->warn(
                'Buat minimal 2 akun pengguna sebelum menjalankan ReportSeeder.'
            );
            return;
        }

        $user1 = $users[0];
        $user2 = $users[1];

        $elektronik = Category::where('name', 'Elektronik')->first();
        $dokumen = Category::where('name', 'Dokumen')->first();
        $aksesoris = Category::where('name', 'Aksesoris')->first();
        $tas = Category::where('name', 'Tas dan Dompet')->first();
        $kunci = Category::where('name', 'Kunci')->first();

        $reports = [
            [
                'user_id' => $user2->id,
                'category_id' => $tas->id,
                'type' => 'found',
                'title' => 'Dompet Cokelat Ditemukan',
                'description' => 'Ditemukan dompet berwarna cokelat di sekitar area perpustakaan.',
                'private_details' => 'Di dalam dompet terdapat kartu anggota dan beberapa kartu lainnya.',
                'location' => 'Perpustakaan Kampus',
                'incident_date' => '2026-11-28',
            ],
            [
                'user_id' => $user2->id,
                'category_id' => $elektronik->id,
                'type' => 'found',
                'title' => 'Flashdisk Hitam Ditemukan',
                'description' => 'Sebuah flashdisk hitam ditemukan di ruang kelas.',
                'private_details' => 'Terdapat gantungan kecil berwarna merah.',
                'location' => 'Gedung Perkuliahan A',
                'incident_date' => '2026-11-29',
            ],
            [
                'user_id' => $user1->id,
                'category_id' => $dokumen->id,
                'type' => 'lost',
                'title' => 'Kartu Identitas Hilang',
                'description' => 'Kartu identitas hilang di sekitar lingkungan kampus.',
                'private_details' => 'Terdapat foto pemilik dan tanda tangan.',
                'location' => 'Area Parkir Kampus',
                'incident_date' => '2026-11-27',
            ],
            [
                'user_id' => $user1->id,
                'category_id' => $kunci->id,
                'type' => 'lost',
                'title' => 'Kunci Motor Hilang',
                'description' => 'Kunci motor dengan gantungan sederhana hilang.',
                'private_details' => 'Gantungan kunci berbentuk lingkaran berwarna biru.',
                'location' => 'Kantin Kampus',
                'incident_date' => '2026-11-30',
            ],
            [
                'user_id' => $user2->id,
                'category_id' => $aksesoris->id,
                'type' => 'found',
                'title' => 'Jam Tangan Ditemukan',
                'description' => 'Ditemukan jam tangan di sekitar lapangan kampus.',
                'private_details' => 'Tali jam berwarna hitam dengan goresan kecil di bagian samping.',
                'location' => 'Lapangan Kampus',
                'incident_date' => '2026-11-30',
            ],
        ];

        foreach ($reports as $report) {
            Report::firstOrCreate(
                [
                    'title' => $report['title'],
                    'user_id' => $report['user_id'],
                ],
                array_merge($report, [
                    'status' => 'dipublikasikan',
                ])
            );
        }

        $this->command->info('Data laporan contoh berhasil ditambahkan.');
    }
}
