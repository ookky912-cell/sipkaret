<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CuacaService
{
    // Koordinat bawaan (perkiraan): Bengkalis, Riau
    public const LAT_BAWAAN = 1.4700;

    public const LON_BAWAAN = 102.1000;

    /**
     * Ambil cuaca saat ini + prakiraan 7 hari dari Open-Meteo.
     * Mengembalikan null kalau API gagal diakses.
     */
    public function ambil(?float $lat, ?float $lon): ?array
    {
        $bawaan = $lat === null || $lon === null;
        $lat = $bawaan ? self::LAT_BAWAAN : $lat;
        $lon = $bawaan ? self::LON_BAWAAN : $lon;

        $key = 'cuaca_'.round($lat, 2).'_'.round($lon, 2);

        $data = Cache::remember($key, now()->addMinutes(30), function () use ($lat, $lon) {
            try {
                $res = Http::timeout(8)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'current' => 'temperature_2m,relative_humidity_2m,weather_code,precipitation',
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max',
                    'timezone' => 'Asia/Jakarta',
                    'forecast_days' => 7,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Gagal mengambil cuaca: '.$e->getMessage());

                return null;
            }

            if (! $res->successful()) {
                Log::warning('Open-Meteo membalas status '.$res->status());

                return null;
            }

            $json = $res->json();
            $cur = $json['current'] ?? null;
            $day = $json['daily'] ?? null;

            if (! $cur || ! $day || empty($day['time'])) {
                return null;
            }

            [$kondisiNow, $ikonNow] = $this->kondisi((int) ($cur['weather_code'] ?? 0));

            $harian = [];
            foreach ($day['time'] as $i => $tanggal) {
                $kode = (int) ($day['weather_code'][$i] ?? 0);
                $mm = (float) ($day['precipitation_sum'][$i] ?? 0);
                $peluang = (int) ($day['precipitation_probability_max'][$i] ?? 0);
                [$label, $ikon] = $this->kondisi($kode);

                $harian[] = [
                    'tanggal' => $tanggal,
                    'kondisi' => $label,
                    'ikon' => $ikon,
                    'suhu_min' => (int) round($day['temperature_2m_min'][$i] ?? 0),
                    'suhu_max' => (int) round($day['temperature_2m_max'][$i] ?? 0),
                    'hujan_mm' => round($mm, 1),
                    'peluang_hujan' => $peluang,
                    'tingkat_hujan' => $mm >= 10 ? 'Tinggi' : ($mm >= 2 ? 'Sedang' : 'Rendah'),
                    'saran' => $this->saran($kode, $mm, $peluang),
                ];
            }

            return [
                'sekarang' => [
                    'suhu' => (int) round($cur['temperature_2m'] ?? 0),
                    'kelembapan' => (int) round($cur['relative_humidity_2m'] ?? 0),
                    'kondisi' => $kondisiNow,
                    'ikon' => $ikonNow,
                    'hujan_mm' => round((float) ($cur['precipitation'] ?? 0), 1),
                ],
                'harian' => $harian,
                'diperbarui' => now()->locale('id')->isoFormat('D MMM Y, HH:mm'),
            ];
        });

        if ($data) {
            $data['lokasi_bawaan'] = $bawaan;
        }

        return $data;
    }

    /**
     * Terjemahkan kode cuaca WMO menjadi label Indonesia + ikon Font Awesome.
     */
    private function kondisi(int $kode): array
    {
        return match (true) {
            $kode === 0 => ['Cerah', 'fa-sun'],
            $kode === 1 => ['Cerah Berawan', 'fa-cloud-sun'],
            $kode === 2 => ['Berawan Sebagian', 'fa-cloud-sun'],
            $kode === 3 => ['Mendung', 'fa-cloud'],
            in_array($kode, [45, 48], true) => ['Berkabut', 'fa-smog'],
            $kode >= 51 && $kode <= 57 => ['Gerimis', 'fa-cloud-rain'],
            in_array($kode, [61, 80], true) => ['Hujan Ringan', 'fa-cloud-rain'],
            in_array($kode, [63, 81], true) => ['Hujan Sedang', 'fa-cloud-showers-heavy'],
            in_array($kode, [65, 66, 67, 82], true) => ['Hujan Lebat', 'fa-cloud-showers-heavy'],
            $kode >= 95 => ['Badai Petir', 'fa-bolt'],
            default => ['Berawan', 'fa-cloud'],
        };
    }

    /**
     * Saran sadap otomatis berdasarkan aturan sederhana (hujan & peluang hujan).
     */
    private function saran(int $kode, float $mm, int $peluang): string
    {
        if ($kode >= 95) {
            return 'Hindari menyadap, ada petir dan hujan lebat.';
        }

        if ($mm >= 10 || $peluang >= 70) {
            return 'Tidak disarankan menyadap. Lateks mudah hanyut terkena hujan.';
        }

        if ($mm >= 2 || $peluang >= 40) {
            return 'Sadap pagi (06.00 - 08.30 WIB) dan selesaikan sebelum hujan. Siapkan penutup mangkuk sadap.';
        }

        return 'Cuaca kondusif. Waktu sadap terbaik pukul 06.00 - 09.30 WIB.';
    }
}
