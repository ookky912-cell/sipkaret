<?php

namespace App\Services;

use App\Models\Cuaca;
use App\Models\RekomendasiNgaret;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Daftar koordinat wilayah sentra perkebunan karet Indonesia
     *
     * @var array<string, array{lat: float, lon: float, nama: string}>
     */
    protected array $wilayah = [
        'Riau' => ['lat' => 0.5071, 'lon' => 101.4478, 'nama' => 'Pekanbaru & Riau'],
        'Kampar' => ['lat' => 0.3342, 'lon' => 101.0253, 'nama' => 'Kampar, Riau'],
        'Siak' => ['lat' => 0.7963, 'lon' => 102.0494, 'nama' => 'Siak, Riau'],
        'Kuansing' => ['lat' => -0.5286, 'lon' => 101.5288, 'nama' => 'Kuantan Singingi, Riau'],
        'Rokan Hulu' => ['lat' => 0.8874, 'lon' => 100.4984, 'nama' => 'Rokan Hulu, Riau'],
        'Sumatera Selatan' => ['lat' => -2.9909, 'lon' => 104.7565, 'nama' => 'Musi Banyuasin & Palembang'],
        'Jambi' => ['lat' => -1.6101, 'lon' => 103.6131, 'nama' => 'Muaro Jambi'],
        'Sumatera Utara' => ['lat' => 3.5952, 'lon' => 98.6722, 'nama' => 'Asahan & Medan'],
        'Kalimantan Barat' => ['lat' => -0.0263, 'lon' => 109.3425, 'nama' => 'Sanggau & Pontianak'],
        'Kalimantan Selatan' => ['lat' => -3.3194, 'lon' => 114.5908, 'nama' => 'Tabalong & Banjarmasin'],
    ];

    /**
     * Dapatkan daftar wilayah perkebunan karet
     *
     * @return array<string, array{lat: float, lon: float, nama: string}>
     */
    public function getDaftarWilayah(): array
    {
        return $this->wilayah;
    }

    /**
     * Konversi kode WMO ke kondisi cuaca standar
     */
    public function mapWmoCodeToCondition(int $code): string
    {
        return match (true) {
            $code === 0 || $code === 1 => 'cerah',
            $code === 2 => 'berawan',
            $code === 3 || $code === 45 || $code === 48 => 'mendung',
            default => 'hujan',
        };
    }

    /**
     * Sinkronisasi data cuaca real-time dari API Open-Meteo & BMKG
     *
     * @return array{success: bool, source: string, current?: array<string, mixed>, error?: string}
     */
    public function syncWeather(string $lokasi = 'Riau'): array
    {
        $coords = $this->wilayah[$lokasi] ?? $this->wilayah['Riau'];
        $latitude = $coords['lat'];
        $longitude = $coords['lon'];

        // Kunci tanggal hari ini dan 4 hari ke depan
        $today = now()->format('Y-m-d');
        $endDate = now()->addDays(4)->format('Y-m-d');

        try {
            // Panggil API Open-Meteo dengan data real-time saat ini + harian
            $response = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,relative_humidity_2m,precipitation,weather_code,wind_speed_10m',
                'daily' => 'weather_code,precipitation_probability_max,temperature_2m_max,temperature_2m_min',
                'start_date' => $today,
                'end_date' => $endDate,
                'timezone' => 'Asia/Jakarta',
            ]);

            if (! $response->successful()) {
                throw new Exception('Open-Meteo API status: '.$response->status());
            }

            $data = $response->json();
            $current = $data['current'] ?? null;
            $dates = $data['daily']['time'] ?? [];
            $codes = $data['daily']['weather_code'] ?? ($data['daily']['weathercode'] ?? []);
            $rainProbabilities = $data['daily']['precipitation_probability_max'] ?? [];
            $maxTemps = $data['daily']['temperature_2m_max'] ?? [];
            $minTemps = $data['daily']['temperature_2m_min'] ?? [];

            foreach ($dates as $index => $tgl) {
                $code = $codes[$index] ?? 0;
                $kondisi = $this->mapWmoCodeToCondition((int) $code);
                $prakiraanHujan = (int) ($rainProbabilities[$index] ?? 0);

                // Jika hari ini (index 0) dan ada data live current, gunakan data sensor live
                if ($index === 0 && $current) {
                    $suhu = (float) ($current['temperature_2m'] ?? 28.0);
                    $kelembapan = (int) ($current['relative_humidity_2m'] ?? 85);
                    $kecepatanAngin = (float) ($current['wind_speed_10m'] ?? 5.0);
                    $currentCode = (int) ($current['weather_code'] ?? $code);
                    $kondisi = $this->mapWmoCodeToCondition($currentCode);
                } else {
                    $maxT = (float) ($maxTemps[$index] ?? 31.0);
                    $minT = (float) ($minTemps[$index] ?? 23.0);
                    $suhu = round(($maxT + $minT) / 2, 1);
                    $kelembapan = 80;
                    $kecepatanAngin = 6.0;
                }

                // 1. Simpan/Update data cuaca di DB
                $cuaca = Cuaca::updateOrCreate(
                    [
                        'tanggal' => $tgl,
                        'lokasi' => $lokasi,
                    ],
                    [
                        'kondisi_cuaca' => $kondisi,
                        'suhu' => $suhu,
                        'kelembapan' => $kelembapan,
                        'kecepatan_angin' => $kecepatanAngin,
                        'prakiraan_hujan' => $prakiraanHujan,
                    ]
                );

                // 2. Tentukan rekomendasi ngaret berdasarkan hujan
                if ($kondisi === 'hujan' || $prakiraanHujan >= 50) {
                    $rekomendasi = 'tunda';
                    $keterangan = $kondisi === 'hujan'
                        ? 'Hujan di perkebunan, penyadapan tidak dapat dilakukan karena getah lateks akan tersapu air.'
                        : 'Peluang hujan tinggi ('.$prakiraanHujan.'%), disarankan menunda penyadapan untuk menjaga kualitas lateks.';
                } else {
                    $rekomendasi = 'sadap';
                    $keterangan = 'Cuaca kondusif dan mendukung. Waktu terbaik menyadap adalah pukul 07.00 - 11.30 WIB.';
                }

                RekomendasiNgaret::updateOrCreate(
                    [
                        'id_cuaca' => $cuaca->id_cuaca,
                    ],
                    [
                        'tanggal' => $tgl,
                        'rekomendasi' => $rekomendasi,
                        'keterangan' => $keterangan,
                    ]
                );
            }

            return [
                'success' => true,
                'source' => 'api',
                'current' => $current,
            ];
        } catch (Exception $e) {
            Log::warning('Gagal sinkronisasi data cuaca Open-Meteo: '.$e->getMessage());

            return [
                'success' => false,
                'source' => 'database',
                'error' => $e->getMessage(),
            ];
        }
    }
}
