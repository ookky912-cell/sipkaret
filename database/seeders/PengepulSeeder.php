<?php

namespace Database\Seeders;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\HargaGetah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PengepulSeeder extends Seeder
{
    /**
     * Seed akun Pembeli / Pengepul contoh secara aman (idempoten, tanpa menghapus data yang sudah ada).
     */
    public function run(): void
    {
        $daftarPengepul = [
            [
                'email' => 'pengepul@sipkaret.com',
                'nama_lengkap' => 'H. Rudi Hartono',
                'nama_usaha' => 'Lapak Karet Sumber Makmur',
                'kabupaten' => 'Bengkalis',
                'harga_beli_per_kg' => 13000,
                'alamat_lapak' => 'Jl. Poros Bantan, Kec. Bantan, Bengkalis',
                'catatan_pembelian' => 'Terima getah bersih & kering mingguan. Siap jemput ke kebun minimal 25 kg.',
                'status_beli_aktif' => true,
            ],
            [
                'email' => 'kud.siak@sipkaret.com',
                'nama_lengkap' => 'Syarifuddin',
                'nama_usaha' => 'KUD Tani Jaya Siak',
                'kabupaten' => 'Siak',
                'harga_beli_per_kg' => 12800,
                'alamat_lapak' => 'Simpang Koto Gasib, Kab. Siak',
                'catatan_pembelian' => 'Timbangan digital transparan, pembayaran tunai atau transfer langsung di tempat.',
                'status_beli_aktif' => true,
            ],
            [
                'email' => 'cv.kampar@sipkaret.com',
                'nama_lengkap' => 'Budi Prasetyo',
                'nama_usaha' => 'CV Karet Bersatu Kampar',
                'kabupaten' => 'Kampar',
                'harga_beli_per_kg' => 12600,
                'alamat_lapak' => 'Jl. Lintas Bangkinang - Pekanbaru, Kampar',
                'catatan_pembelian' => 'Buka setiap Senin - Sabtu pukul 07.30 - 16.30 WIB. Menerima bokar bersih.',
                'status_beli_aktif' => true,
            ],
        ];

        $createdPengepul = [];

        foreach ($daftarPengepul as $item) {
            $user = User::where('email', $item['email'])->first();

            if ($user === null) {
                $user = User::create([
                    'nama_lengkap' => $item['nama_lengkap'],
                    'email' => $item['email'],
                    'password' => Hash::make('pengepul karet 2026'),
                    'kabupaten' => $item['kabupaten'],
                    'nama_usaha' => $item['nama_usaha'],
                    'harga_beli_per_kg' => $item['harga_beli_per_kg'],
                    'alamat_lapak' => $item['alamat_lapak'],
                    'catatan_pembelian' => $item['catatan_pembelian'],
                    'status_beli_aktif' => $item['status_beli_aktif'],
                ]);
                $user->role = 'pengepul';
                $user->save();
            }

            HargaGetah::updateOrCreate(
                [
                    'tanggal' => now('Asia/Jakarta')->toDateString(),
                    'wilayah' => $item['kabupaten'],
                    'sumber_harga' => $item['nama_usaha'],
                ],
                [
                    'id_user' => $user->id_user,
                    'harga_per_kg' => $item['harga_beli_per_kg'],
                ]
            );

            $createdPengepul[] = $user;
        }

        // Buat 1 contoh percakapan awal antara petani pertama dan pengepul utama jika belum ada percakapan
        $samplePetani = User::whereIn('role', ['petani', 'user'])->orderBy('id_user')->first();
        $mainPengepul = $createdPengepul[0] ?? null;

        if ($samplePetani !== null && $mainPengepul !== null) {
            $conversation = ChatConversation::firstOrCreate(
                [
                    'petani_id' => $samplePetani->id_user,
                    'pengepul_id' => $mainPengepul->id_user,
                ],
                [
                    'last_message_at' => now(),
                ]
            );

            if ($conversation->messages()->count() === 0) {
                ChatMessage::create([
                    'id_conversation' => $conversation->id_conversation,
                    'sender_id' => $mainPengepul->id_user,
                    'body' => 'Halo Pak/Bu, hari ini Lapak Karet Sumber Makmur buka pembelian getah di harga Rp 13.000/Kg. Jika ada hasil sadapan yang siap timbang, silakan kirim perkiraan beratnya di chat ini ya.',
                    'offer_price' => 13000,
                ]);
                $conversation->update(['last_message_at' => now()]);
            }
        }
    }
}
