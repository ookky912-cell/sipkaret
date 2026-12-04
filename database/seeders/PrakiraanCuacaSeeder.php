<?php

namespace Database\Seeders;

use App\Models\Kebun;
use App\Models\PrakiraanCuaca;
use App\Models\User;
use Illuminate\Database\Seeder;

class PrakiraanCuacaSeeder extends Seeder
{
    public function run(): void
    {
        // Prakiraan 7 hari ke depan (hari pertama = hari ini)
        $contoh = [
            ['kondisi' => 'Cerah Berawan', 'suhu_c' => 29, 'curah_hujan' => 'Rendah', 'saran_sadap' => 'Cuaca kondusif. Waktu sadap terbaik pukul 06.00 - 09.30 WIB.'],
            ['kondisi' => 'Cerah',         'suhu_c' => 31, 'curah_hujan' => 'Rendah', 'saran_sadap' => 'Sangat baik untuk menyadap. Mulai lebih pagi agar lateks tidak cepat membeku.'],
            ['kondisi' => 'Berawan',       'suhu_c' => 28, 'curah_hujan' => 'Sedang', 'saran_sadap' => 'Aman untuk menyadap, tetap siapkan penutup mangkuk sadap.'],
            ['kondisi' => 'Hujan Ringan',  'suhu_c' => 27, 'curah_hujan' => 'Sedang', 'saran_sadap' => 'Sadap setelah hujan reda dan kulit pohon agak kering.'],
            ['kondisi' => 'Hujan Lebat',   'suhu_c' => 26, 'curah_hujan' => 'Tinggi', 'saran_sadap' => 'Tidak disarankan menyadap. Lateks mudah hanyut dan kualitas turun.'],
            ['kondisi' => 'Berawan',       'suhu_c' => 28, 'curah_hujan' => 'Sedang', 'saran_sadap' => 'Cukup baik. Pastikan alur sadap sudah kering sebelum mulai.'],
            ['kondisi' => 'Cerah Berawan', 'suhu_c' => 30, 'curah_hujan' => 'Rendah', 'saran_sadap' => 'Cuaca kembali kondusif. Waktu sadap terbaik pukul 06.00 - 09.30 WIB.'],
        ];

        foreach (User::where('role', 'petani')->get() as $petani) {
            // Pakai kebun yang sudah ada, atau buat satu kebun contoh
            $kebun = Kebun::where('id_petani', $petani->id_user)->first()
                ?? Kebun::unguarded(fn () => Kebun::create([
                    'id_petani' => $petani->id_user,
                    'nama_blok' => 'Blok A',
                    'luas_ha' => 2.00,
                    'jumlah_pohon' => 800,
                ]));

            foreach ($contoh as $i => $data) {
                $tanggal = now()->addDays($i)->toDateString();

                PrakiraanCuaca::unguarded(fn () => PrakiraanCuaca::updateOrCreate(
                    ['id_kebun' => $kebun->id_kebun, 'tanggal' => $tanggal],
                    $data
                ));
            }
        }
    }
}
