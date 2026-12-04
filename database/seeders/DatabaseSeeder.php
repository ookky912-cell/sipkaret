<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database based on db_sipetani_karet.sql with Indonesian regional prices.
     */
    public function run(): void
    {
        $passwordHash = Hash::make('password');

        // 1. Nonaktifkan foreign key check dan truncate tabel
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kontak')->truncate();
        DB::table('penjualan')->truncate();
        DB::table('harga_getah')->truncate();
        DB::table('hasil_sadapan')->truncate();
        DB::table('rekomendasi_ngaret')->truncate();
        DB::table('cuaca')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Data Master Users (Petani & Admin sesuai RBAC Jobsheet 5)
        $users = [
            [
                'id_user' => 1,
                'email' => 'roslina@gmail.com',
                'password' => $passwordHash,
                'nama_lengkap' => 'Roslina',
                'role' => 'petani',
                'luas_lahan' => 1.00,
            ],
            [
                'id_user' => 2,
                'email' => 'mardiana@gmail.com',
                'password' => $passwordHash,
                'nama_lengkap' => 'Mardiana',
                'role' => 'petani',
                'luas_lahan' => 1.00,
            ],
            [
                'id_user' => 3,
                'email' => 'okky@gmail.com',
                'password' => $passwordHash,
                'nama_lengkap' => 'Okky Ade Prasetyo',
                'role' => 'petani',
                'luas_lahan' => 0.50,
            ],
            [
                'id_user' => 4,
                'email' => 'admin@sipkaret.com',
                'password' => $passwordHash,
                'nama_lengkap' => 'Administrator SIPKaret',
                'role' => 'admin',
                'luas_lahan' => null,
            ],
        ];
        DB::table('users')->insert($users);

        // 3. Data Referensi Cuaca (4 hari + hari ini)
        $today = now()->toDateString();
        $cuaca = [
            [
                'id_cuaca' => 1,
                'tanggal' => '2026-10-10',
                'lokasi' => 'Riau',
                'kondisi_cuaca' => 'cerah',
                'prakiraan_hujan' => 10,
            ],
            [
                'id_cuaca' => 2,
                'tanggal' => '2026-10-11',
                'lokasi' => 'Riau',
                'kondisi_cuaca' => 'mendung',
                'prakiraan_hujan' => 55,
            ],
            [
                'id_cuaca' => 3,
                'tanggal' => '2026-10-12',
                'lokasi' => 'Riau',
                'kondisi_cuaca' => 'hujan',
                'prakiraan_hujan' => 90,
            ],
            [
                'id_cuaca' => 4,
                'tanggal' => '2026-10-13',
                'lokasi' => 'Riau',
                'kondisi_cuaca' => 'berawan',
                'prakiraan_hujan' => 30,
            ],
            [
                'id_cuaca' => 5,
                'tanggal' => $today,
                'lokasi' => 'Riau',
                'kondisi_cuaca' => 'cerah',
                'prakiraan_hujan' => 15,
            ],
        ];
        DB::table('cuaca')->insert($cuaca);

        // 4. Data Rekomendasi Waktu Ngaret
        $rekomendasi = [
            [
                'id_rekomendasi' => 1,
                'id_cuaca' => 1,
                'tanggal' => '2026-10-10',
                'rekomendasi' => 'sadap',
                'keterangan' => 'Waktu Baik untuk Menyadap (07.00 - 11.30)',
            ],
            [
                'id_rekomendasi' => 2,
                'id_cuaca' => 2,
                'tanggal' => '2026-10-11',
                'rekomendasi' => 'tunda',
                'keterangan' => 'Peluang hujan tinggi, sebaiknya tunda',
            ],
            [
                'id_rekomendasi' => 3,
                'id_cuaca' => 3,
                'tanggal' => '2026-10-12',
                'rekomendasi' => 'tunda',
                'keterangan' => 'Hujan, penyadapan tidak dilakukan',
            ],
            [
                'id_rekomendasi' => 4,
                'id_cuaca' => 4,
                'tanggal' => '2026-10-13',
                'rekomendasi' => 'sadap',
                'keterangan' => 'Cuaca mendukung, mulai pukul 07.00',
            ],
            [
                'id_rekomendasi' => 5,
                'id_cuaca' => 5,
                'tanggal' => $today,
                'rekomendasi' => 'sadap',
                'keterangan' => 'Cuaca kondusif, waktu terbaik menyadap 07.00 - 11.30 WIB',
            ],
        ];
        DB::table('rekomendasi_ngaret')->insert($rekomendasi);

        // 5. Data Referensi Harga Getah Nasional Berbagai Daerah Indonesia
        $hargaGetah = [
            [
                'id_harga' => 1,
                'tanggal' => $today,
                'wilayah' => 'Riau (Siak & Kampar)',
                'harga_per_kg' => 12500.00,
                'sumber_harga' => 'Pengepul Lokal Siak',
            ],
            [
                'id_harga' => 2,
                'tanggal' => $today,
                'wilayah' => 'Sumatera Selatan (Musi Banyuasin)',
                'harga_per_kg' => 12700.00,
                'sumber_harga' => 'Pasar Lelang Karet',
            ],
            [
                'id_harga' => 3,
                'tanggal' => $today,
                'wilayah' => 'Jambi (Muaro Jambi)',
                'harga_per_kg' => 12200.00,
                'sumber_harga' => 'KUD Sumber Makmur',
            ],
            [
                'id_harga' => 4,
                'tanggal' => $today,
                'wilayah' => 'Sumatera Utara (Asahan)',
                'harga_per_kg' => 12400.00,
                'sumber_harga' => 'Pabrik Crumb Rubber',
            ],
            [
                'id_harga' => 5,
                'tanggal' => $today,
                'wilayah' => 'Sumatera Barat (Dharmasraya)',
                'harga_per_kg' => 12100.00,
                'sumber_harga' => 'Pengepul Desa',
            ],
            [
                'id_harga' => 6,
                'tanggal' => $today,
                'wilayah' => 'Kalimantan Barat (Sanggau)',
                'harga_per_kg' => 11900.00,
                'sumber_harga' => 'Koperasi Tani Mandiri',
            ],
            [
                'id_harga' => 7,
                'tanggal' => $today,
                'wilayah' => 'Kalimantan Selatan (Tabalong)',
                'harga_per_kg' => 11800.00,
                'sumber_harga' => 'Pedagang Pengumpul',
            ],
            [
                'id_harga' => 8,
                'tanggal' => $today,
                'wilayah' => 'Lampung (Tulang Bawang)',
                'harga_per_kg' => 12000.00,
                'sumber_harga' => 'Pengepul Pabrik',
            ],
            [
                'id_harga' => 9,
                'tanggal' => '2026-10-13',
                'wilayah' => 'Riau (Siak & Kampar)',
                'harga_per_kg' => 12000.00,
                'sumber_harga' => 'Pembeli',
            ],
            [
                'id_harga' => 10,
                'tanggal' => '2026-10-10',
                'wilayah' => 'Riau (Siak & Kampar)',
                'harga_per_kg' => 11800.00,
                'sumber_harga' => 'Pembeli',
            ],
            [
                'id_harga' => 11,
                'tanggal' => '2026-10-08',
                'wilayah' => 'Riau (Siak & Kampar)',
                'harga_per_kg' => 11500.00,
                'sumber_harga' => 'Pembeli',
            ],
        ];
        DB::table('harga_getah')->insert($hargaGetah);

        // 6. Data Transaksi Hasil Sadapan Harian
        $hasilSadapan = [
            [
                'id_user' => 1,
                'tanggal' => '2026-10-10',
                'jumlah_kg' => 10.00,
                'catatan' => null,
            ],
            [
                'id_user' => 1,
                'tanggal' => '2026-10-11',
                'jumlah_kg' => 0.00,
                'catatan' => 'Tidak menyadap karena hujan',
            ],
            [
                'id_user' => 1,
                'tanggal' => '2026-10-12',
                'jumlah_kg' => 0.00,
                'catatan' => 'Tidak menyadap karena hujan',
            ],
            [
                'id_user' => 1,
                'tanggal' => '2026-10-13',
                'jumlah_kg' => 9.50,
                'catatan' => null,
            ],
            [
                'id_user' => 1,
                'tanggal' => $today,
                'jumlah_kg' => 12.00,
                'catatan' => 'Sadapan pagi lancar, lateks kental',
            ],
            [
                'id_user' => 2,
                'tanggal' => '2026-10-10',
                'jumlah_kg' => 8.00,
                'catatan' => null,
            ],
            [
                'id_user' => 2,
                'tanggal' => '2026-10-13',
                'jumlah_kg' => 7.50,
                'catatan' => null,
            ],
        ];
        DB::table('hasil_sadapan')->insert($hasilSadapan);

        // 7. Data Riwayat Penjualan Getah
        $penjualan = [
            [
                'id_user' => 1,
                'id_harga' => 10,
                'tanggal_jual' => '2026-10-10',
                'jumlah_kg' => 10.00,
                'harga_per_kg' => 11800.00,
                'nama_pembeli' => 'Pak Anto',
                'total' => 118000.00,
            ],
            [
                'id_user' => 1,
                'id_harga' => 9,
                'tanggal_jual' => '2026-10-13',
                'jumlah_kg' => 9.50,
                'harga_per_kg' => 12000.00,
                'nama_pembeli' => 'Pak Anto',
                'total' => 114000.00,
            ],
            [
                'id_user' => 2,
                'id_harga' => 10,
                'tanggal_jual' => '2026-10-10',
                'jumlah_kg' => 8.00,
                'harga_per_kg' => 11800.00,
                'nama_pembeli' => 'Pak Anto',
                'total' => 94400.00,
            ],
        ];
        DB::table('penjualan')->insert($penjualan);
    }
}
