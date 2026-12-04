<?php

namespace App\Http\Controllers;

use App\Models\Cuaca;
use App\Services\WeatherService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CuacaController extends Controller
{
    /**
     * Tampilkan menu Cuaca & Rekomendasi Waktu Ngaret dengan Real-Time Weather Sensor
     */
    public function index(Request $request, WeatherService $weatherService): View
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $lokasi = $request->query('lokasi', 'Riau');
        $daftarWilayah = $weatherService->getDaftarWilayah();

        if (! array_key_exists($lokasi, $daftarWilayah)) {
            $lokasi = 'Riau';
        }

        // Sinkronisasi jika refresh diminta ATAU data tanggal hari ini untuk lokasi tersebut belum ada
        $apiError = false;
        if ($request->has('refresh') || ! Cuaca::where('tanggal', $today)->where('lokasi', $lokasi)->exists()) {
            $syncResult = $weatherService->syncWeather($lokasi);
            if (! ($syncResult['success'] ?? false)) {
                $apiError = true;
            }
        }

        // Ambil data hari ini untuk lokasi terpilih
        $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
            ->where('tanggal', $today)
            ->where('lokasi', $lokasi)
            ->first();

        // Fallback jika belum ada, ambil data paling akhir untuk lokasi tersebut
        if (! $cuacaHariIni) {
            $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
                ->where('lokasi', $lokasi)
                ->orderBy('tanggal', 'desc')
                ->first();
        }

        // Fallback global jika lokasi baru belum punya record
        if (! $cuacaHariIni) {
            $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
                ->orderBy('tanggal', 'desc')
                ->first();
        }

        // Ambil daftar prakiraan cuaca 4 hari ke depan
        $daftarCuaca = Cuaca::with('rekomendasiNgaret')
            ->where('lokasi', $lokasi)
            ->where('tanggal', '>=', $cuacaHariIni?->tanggal ?? $today)
            ->orderBy('tanggal', 'asc')
            ->limit(4)
            ->get();

        if ($daftarCuaca->isEmpty()) {
            $daftarCuaca = Cuaca::with('rekomendasiNgaret')
                ->where('tanggal', '>=', $cuacaHariIni?->tanggal ?? $today)
                ->orderBy('tanggal', 'asc')
                ->limit(4)
                ->get();
        }

        return view('petani.cuaca', [
            'cuacaHariIni' => $cuacaHariIni,
            'daftarCuaca' => $daftarCuaca,
            'daftarWilayah' => $daftarWilayah,
            'selectedLokasi' => $lokasi,
            'apiError' => $apiError,
        ]);
    }

    /**
     * Refresh data cuaca real-time via POST/GET
     */
    public function refresh(Request $request, WeatherService $weatherService): RedirectResponse
    {
        $daftarWilayah = $weatherService->getDaftarWilayah();
        $lokasi = (string) $request->input('lokasi', $request->query('lokasi', 'Riau'));

        if (! array_key_exists($lokasi, $daftarWilayah)) {
            $lokasi = 'Riau';
        }

        $syncResult = $weatherService->syncWeather($lokasi);

        if (! ($syncResult['success'] ?? false)) {
            return redirect()->route('cuaca', ['lokasi' => $lokasi])
                ->with('warning', "Gagal menyinkronkan data cuaca terbaru wilayah {$lokasi}. Menampilkan data cuaca terakhir yang tersimpan.");
        }

        return redirect()->route('cuaca', ['lokasi' => $lokasi])
            ->with('success', "Data cuaca real-time wilayah {$lokasi} berhasil diperbarui.");
    }
}
