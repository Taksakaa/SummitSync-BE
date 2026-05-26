<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JalurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $dataJalur = [
            [
                'nama_jalur' => 'Selo',
                'via' => 'Boyolali',
                'harga' => 150000,
                'kuota_maksimal' => 150,
                'status' => 'buka',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_jalur' => 'Suwanting',
                'via' => 'Magelang',
                'harga' => 150000,
                'kuota_maksimal' => 100,
                'status' => 'buka',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_jalur' => 'Wekas',
                'via' => 'Magelang',
                'harga' => 125000,
                'kuota_maksimal' => 100,
                'status' => 'buka',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_jalur' => 'Thekelan',
                'via' => 'Semarang',
                'harga' => 125000,
                'kuota_maksimal' => 80,
                'status' => 'buka',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_jalur' => 'Gancik',
                'via' => 'Boyolali',
                'harga' => 125000,
                'kuota_maksimal' => 50,
                'status' => 'tutup', // Contoh jika ada jalur yang sedang tutup/maintenance
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // Insert data ke tabel 'jalurs' (pastikan nama tabel sesuai dengan migration kamu)
        DB::table('jalurs')->insert($dataJalur);
    }
}