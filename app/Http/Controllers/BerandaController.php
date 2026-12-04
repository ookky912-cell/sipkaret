<?php

namespace App\Http\Controllers;

use App\Models\Cuaca;
use App\Models\HargaGetah;
use App\Models\HasilSadapan;
use App\Models\User;
use App\Services\HargaDaerahService;
use App\Services\WeatherService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    /**
     * Tampilkan landing page website untuk tamu maupun pengguna yang sedang masuk.
     */
    public function landing(HargaDaerahService $hargaDaerahService): View
    {
        $pembeliAktifQuery = User::query()
            ->where('role', 'pengepul')
            ->where('status_beli_aktif', true)
            ->whereNotNull('harga_beli_per_kg');

        $pembeliTerbaik = (clone $pembeliAktifQuery)
            ->orderByDesc('harga_beli_per_kg')
            ->first();
        $jumlahPembeliAktif = (clone $pembeliAktifQuery)->count();

        $ringkasanHargaDaerah = $hargaDaerahService->hitungStatistikDaerah()->first();
        $hargaTerkini = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->first();
        $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
            ->where('tanggal', now()->toDateString())
            ->first() ?? Cuaca::with('rekomendasiNgaret')->orderBy('tanggal', 'desc')->first();

        return view('public.landing', [
            'pembeliTerbaik' => $pembeliTerbaik,
            'jumlahPembeliAktif' => $jumlahPembeliAktif,
            'ringkasanHargaDaerah' => $ringkasanHargaDaerah,
            'hargaTerkini' => $hargaTerkini,
            'cuacaHariIni' => $cuacaHariIni,
        ]);
    }

    /**
     * Tampilkan Beranda / Dashboard utama Petani
     */
    public function index(WeatherService $weatherService): View
    {
        $user = Auth::user();

        // 1. Harga getah terkini
        $hargaTerkini = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->first();

        // 2. Total getah bulan ini (SUM hasil_sadapan milik user)
        $totalGetahBulanIni = HasilSadapan::where('id_user', $user->id_user)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah_kg');

        // 3. Sadapan hari ini milik user
        $sadapanHariIni = HasilSadapan::where('id_user', $user->id_user)
            ->where('tanggal', now()->toDateString())
            ->first();

        // 4. Cuaca dan Rekomendasi Sadap hari ini
        $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
            ->where('tanggal', now()->toDateString())
            ->first();

        if (! $cuacaHariIni) {
            $weatherService->syncWeather('Riau');
            $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
                ->where('tanggal', now()->toDateString())
                ->first();
        }

        if (! $cuacaHariIni) {
            $cuacaHariIni = Cuaca::with('rekomendasiNgaret')
                ->orderBy('tanggal', 'desc')
                ->first();
        }

        // 5. Harga getah / informasi harga terbaru (tanpa filter id_user)
        $penjualanTerakhir = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->first();

        // Riwayat 5 sadapan terakhir untuk evaluasi cepat
        $riwayatTerbaru = HasilSadapan::where('id_user', $user->id_user)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        return view('petani.beranda', [
            'user' => $user,
            'hargaTerkini' => $hargaTerkini,
            'totalGetahBulanIni' => $totalGetahBulanIni,
            'sadapanHariIni' => $sadapanHariIni,
            'cuacaHariIni' => $cuacaHariIni,
            'penjualanTerakhir' => $penjualanTerakhir,
            'riwayatTerbaru' => $riwayatTerbaru,
        ]);
    }
}
