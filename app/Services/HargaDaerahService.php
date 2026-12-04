<?php

namespace App\Services;

use App\Models\Penjualan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HargaDaerahService
{
    public const int HARGA_MIN_WAJAR = 5000;

    public const int HARGA_MAX_WAJAR = 25000;

    public const int PERIODE_HARI = 30;

    /**
     * Daftar kabupaten/kota sentra karet Indonesia beserta provinsi dan pulaunya.
     *
     * @return array<string, array{provinsi: string, pulau: string}>
     */
    public function daftarKabupaten(): array
    {
        return [
            // Riau
            'Bengkalis' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Kampar' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Siak' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Kuantan Singingi' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Rokan Hulu' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Rokan Hilir' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Pelalawan' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Indragiri Hulu' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Indragiri Hilir' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Pekanbaru' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Dumai' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],
            'Kepulauan Meranti' => ['provinsi' => 'Riau', 'pulau' => 'Sumatera'],

            // Sumatera Selatan
            'Musi Banyuasin' => ['provinsi' => 'Sumatera Selatan', 'pulau' => 'Sumatera'],
            'Banyuasin' => ['provinsi' => 'Sumatera Selatan', 'pulau' => 'Sumatera'],
            'Ogan Ilir' => ['provinsi' => 'Sumatera Selatan', 'pulau' => 'Sumatera'],
            'Muara Enim' => ['provinsi' => 'Sumatera Selatan', 'pulau' => 'Sumatera'],

            // Jambi
            'Batanghari' => ['provinsi' => 'Jambi', 'pulau' => 'Sumatera'],
            'Muaro Jambi' => ['provinsi' => 'Jambi', 'pulau' => 'Sumatera'],
            'Bungo' => ['provinsi' => 'Jambi', 'pulau' => 'Sumatera'],
            'Tebo' => ['provinsi' => 'Jambi', 'pulau' => 'Sumatera'],

            // Sumatera Utara
            'Asahan' => ['provinsi' => 'Sumatera Utara', 'pulau' => 'Sumatera'],
            'Labuhanbatu' => ['provinsi' => 'Sumatera Utara', 'pulau' => 'Sumatera'],
            'Simalungun' => ['provinsi' => 'Sumatera Utara', 'pulau' => 'Sumatera'],
            'Langkat' => ['provinsi' => 'Sumatera Utara', 'pulau' => 'Sumatera'],

            // Lampung & Aceh
            'Tulang Bawang' => ['provinsi' => 'Lampung', 'pulau' => 'Sumatera'],
            'Mesuji' => ['provinsi' => 'Lampung', 'pulau' => 'Sumatera'],
            'Way Kanan' => ['provinsi' => 'Lampung', 'pulau' => 'Sumatera'],
            'Aceh Timur' => ['provinsi' => 'Aceh', 'pulau' => 'Sumatera'],
            'Aceh Tamiang' => ['provinsi' => 'Aceh', 'pulau' => 'Sumatera'],

            // Kalimantan
            'Sanggau' => ['provinsi' => 'Kalimantan Barat', 'pulau' => 'Kalimantan'],
            'Landak' => ['provinsi' => 'Kalimantan Barat', 'pulau' => 'Kalimantan'],
            'Ketapang' => ['provinsi' => 'Kalimantan Barat', 'pulau' => 'Kalimantan'],
            'Tabalong' => ['provinsi' => 'Kalimantan Selatan', 'pulau' => 'Kalimantan'],
            'Balangan' => ['provinsi' => 'Kalimantan Selatan', 'pulau' => 'Kalimantan'],
            'Tanah Laut' => ['provinsi' => 'Kalimantan Selatan', 'pulau' => 'Kalimantan'],
            'Kotawaringin Timur' => ['provinsi' => 'Kalimantan Tengah', 'pulau' => 'Kalimantan'],
            'Kapuas' => ['provinsi' => 'Kalimantan Tengah', 'pulau' => 'Kalimantan'],
        ];
    }

    /**
     * Daftar kabupaten dikelompokkan berdasarkan provinsi untuk dropdown <optgroup>.
     *
     * @return array<string, list<string>>
     */
    public function daftarKabupatenPerProvinsi(): array
    {
        $grouped = [];

        foreach ($this->daftarKabupaten() as $kabupaten => $info) {
            $grouped[$info['provinsi']][] = $kabupaten;
        }

        return $grouped;
    }

    /**
     * Hitung nilai tengah (median) dari daftar harga.
     *
     * @param  list<float|int>  $nilai
     */
    public function hitungMedian(array $nilai): int
    {
        $count = count($nilai);

        if ($count === 0) {
            return 0;
        }

        sort($nilai);
        $mid = intdiv($count, 2);

        if ($count % 2 === 1) {
            return (int) round($nilai[$mid]);
        }

        return (int) round(($nilai[$mid - 1] + $nilai[$mid]) / 2);
    }

    /**
     * Hitung statistik harga getah per daerah dari laporan penjualan nyata petani.
     *
     * @return Collection<int, array{
     *     kabupaten: string,
     *     provinsi: string,
     *     pulau: string,
     *     median: int,
     *     harga_min: int,
     *     harga_max: int,
     *     jumlah_laporan: int,
     *     jumlah_petani: int,
     *     tanggal_terakhir: string,
     *     tren: string
     * }>
     */
    public function hitungStatistikDaerah(int $hariTerakhir = self::PERIODE_HARI): Collection
    {
        $batasTanggal = now()->subDays($hariTerakhir)->toDateString();
        $batasTren = now()->subDays(intdiv($hariTerakhir, 2))->toDateString();
        $metaWilayah = $this->daftarKabupaten();

        $rows = DB::table('penjualan')
            ->join('users', 'penjualan.id_user', '=', 'users.id_user')
            ->whereNotNull('users.kabupaten')
            ->where('users.kabupaten', '!=', '')
            ->where('penjualan.tanggal_jual', '>=', $batasTanggal)
            ->whereBetween('penjualan.harga_per_kg', [self::HARGA_MIN_WAJAR, self::HARGA_MAX_WAJAR])
            ->select([
                'users.kabupaten',
                'penjualan.id_user',
                'penjualan.harga_per_kg',
                'penjualan.tanggal_jual',
            ])
            ->get();

        return $rows
            ->groupBy('kabupaten')
            ->map(function (Collection $items, string $kabupaten) use ($metaWilayah, $batasTren): array {
                $semuaHarga = $items->pluck('harga_per_kg')->map(fn ($v): float => (float) $v)->all();
                $median = $this->hitungMedian($semuaHarga);

                $hargaTerbaru = $items
                    ->filter(fn ($row): bool => $row->tanggal_jual >= $batasTren)
                    ->pluck('harga_per_kg')
                    ->map(fn ($v): float => (float) $v)
                    ->values()
                    ->all();

                $hargaSebelumnya = $items
                    ->filter(fn ($row): bool => $row->tanggal_jual < $batasTren)
                    ->pluck('harga_per_kg')
                    ->map(fn ($v): float => (float) $v)
                    ->values()
                    ->all();

                $tren = 'stabil';
                if (count($hargaTerbaru) > 0 && count($hargaSebelumnya) > 0) {
                    $selisihTren = $this->hitungMedian($hargaTerbaru) - $this->hitungMedian($hargaSebelumnya);
                    if ($selisihTren >= 100) {
                        $tren = 'naik';
                    } elseif ($selisihTren <= -100) {
                        $tren = 'turun';
                    }
                }

                $meta = $metaWilayah[$kabupaten] ?? ['provinsi' => 'Indonesia', 'pulau' => 'Lainnya'];

                return [
                    'kabupaten' => $kabupaten,
                    'provinsi' => $meta['provinsi'],
                    'pulau' => $meta['pulau'],
                    'median' => $median,
                    'harga_min' => (int) round(min($semuaHarga)),
                    'harga_max' => (int) round(max($semuaHarga)),
                    'jumlah_laporan' => $items->count(),
                    'jumlah_petani' => $items->pluck('id_user')->unique()->count(),
                    'tanggal_terakhir' => (string) $items->max('tanggal_jual'),
                    'tren' => $tren,
                ];
            })
            ->sortByDesc(fn (array $item): array => [$item['jumlah_laporan'], $item['tanggal_terakhir']])
            ->values();
    }

    /**
     * Ambil transaksi penjualan terakhir milik petani tertentu.
     */
    public function hargaTerakhirUser(int $userId): ?Penjualan
    {
        return Penjualan::where('id_user', $userId)
            ->orderBy('tanggal_jual', 'desc')
            ->orderBy('id_penjualan', 'desc')
            ->first();
    }

    /**
     * Bandingkan harga jual terakhir petani dengan median daerahnya.
     *
     * @param  Collection<int, array<string, mixed>>  $statistikDaerah
     * @return array{kabupaten: string, median: int, selisih: int, status: string, jumlah_laporan: int}|null
     */
    public function perbandinganDenganDaerah(?Penjualan $penjualanTerakhir, ?string $kabupaten, Collection $statistikDaerah): ?array
    {
        if (! $penjualanTerakhir || empty($kabupaten)) {
            return null;
        }

        $dataDaerah = $statistikDaerah->firstWhere('kabupaten', $kabupaten);
        if (! $dataDaerah) {
            return null;
        }

        $selisih = (int) round((float) $penjualanTerakhir->harga_per_kg - $dataDaerah['median']);

        $status = 'sesuai';
        if ($selisih < -50) {
            $status = 'di_bawah';
        } elseif ($selisih > 50) {
            $status = 'di_atas';
        }

        return [
            'kabupaten' => $kabupaten,
            'median' => (int) $dataDaerah['median'],
            'selisih' => $selisih,
            'status' => $status,
            'jumlah_laporan' => (int) $dataDaerah['jumlah_laporan'],
        ];
    }
}
