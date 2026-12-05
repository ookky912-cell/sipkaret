<?php

namespace App\Http\Controllers;

use App\Models\HargaGetah;
use App\Models\HasilSadapan;
use App\Models\Penjualan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HasilSadapanController extends Controller
{
    /**
     * Halaman 3: Catat Hasil Sadapan (Form Input)
     */
    public function catatHasil(): View
    {
        $hargaTerkini = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->first();
        $user = Auth::user();

        $sadapanHariIni = $user
            ? HasilSadapan::where('id_user', $user->id_user)->where('tanggal', now()->toDateString())->first()
            : null;

        $riwayatSingkat = $user
            ? HasilSadapan::where('id_user', $user->id_user)->orderBy('tanggal', 'desc')->limit(3)->get()
            : collect();

        return view('petani.catat-hasil', [
            'hargaTerkini' => $hargaTerkini,
            'sadapanHariIni' => $sadapanHariIni,
            'riwayatSingkat' => $riwayatSingkat,
        ]);
    }

    /**
     * Simpan dari formulir Catat Hasil
     */
    public function simpanHasil(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('warning', 'Silakan masuk terlebih dahulu untuk menyimpan catatan hasil sadapan ke akun Anda.');
        }

        $userId = Auth::id();

        $data = $request->validate([
            'tanggal' => 'required|date',
            'jumlah_kg' => 'required|numeric|min:0|max:9999.99',
            'harga_per_kg' => 'nullable|numeric|min:0',
            'nama_pembeli' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal sadapan wajib diisi.',
            'jumlah_kg.required' => 'Jumlah getah (kg) wajib diisi.',
            'jumlah_kg.numeric' => 'Jumlah getah harus berupa angka.',
            'jumlah_kg.min' => 'Jumlah getah tidak boleh negatif.',
        ]);

        $hasil = HasilSadapan::updateOrCreate(
            [
                'id_user' => $userId,
                'tanggal' => $data['tanggal'],
            ],
            [
                'jumlah_kg' => $data['jumlah_kg'],
                'catatan' => $data['catatan'] ?? null,
            ]
        );

        $hargaPerKg = (float) ($data['harga_per_kg'] ?? 0);
        if ($hargaPerKg > 0 && (float) $data['jumlah_kg'] > 0) {
            $totalPendapatan = (float) $data['jumlah_kg'] * $hargaPerKg;
            $namaPembeli = ! empty($data['nama_pembeli']) ? $data['nama_pembeli'] : 'Pengepul';

            $refHarga = HargaGetah::where('tanggal', $data['tanggal'])->first();

            Penjualan::create([
                'id_user' => $userId,
                'id_harga' => $refHarga?->id_harga,
                'tanggal_jual' => $data['tanggal'],
                'jumlah_kg' => $data['jumlah_kg'],
                'harga_per_kg' => $hargaPerKg,
                'nama_pembeli' => $namaPembeli,
                'total' => $totalPendapatan,
            ]);
        }

        return redirect()->route('hasil-sadapan')
            ->with('success', 'Hasil sadapan dan perhitungan pendapatan berhasil disimpan.');
    }

    /**
     * Halaman Utama Hasil Sadapan & Riwayat
     */
    public function riwayat(Request $request): View
    {
        $userId = Auth::id();

        $querySadapan = HasilSadapan::query();
        if ($userId) {
            $querySadapan->where('id_user', $userId);
        }

        if ($request->filled('bulan')) {
            $querySadapan->whereMonth('tanggal', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $querySadapan->whereYear('tanggal', $request->tahun);
        }

        $daftarHasil = $querySadapan->orderBy('tanggal', 'desc')->get();

        $queryPenjualan = Penjualan::query();
        if ($userId) {
            $queryPenjualan->where('id_user', $userId);
        }
        if ($request->filled('bulan')) {
            $queryPenjualan->whereMonth('tanggal_jual', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $queryPenjualan->whereYear('tanggal_jual', $request->tahun);
        }

        $daftarPenjualan = $queryPenjualan->orderBy('tanggal_jual', 'desc')->get();

        $sampahPenjualan = $userId
            ? Penjualan::onlyTrashed()
                ->where('id_user', $userId)
                ->where('deleted_at', '>=', now()->subDays(30))
                ->orderBy('deleted_at', 'desc')
                ->get()
            : collect();

        $totalKg = $daftarHasil->sum('jumlah_kg');
        $hariMenyadap = $daftarHasil->where('jumlah_kg', '>', 0)->count();
        $totalPendapatan = $daftarPenjualan->sum('total');
        $rataRata = $hariMenyadap > 0 ? round($totalKg / $hariMenyadap, 1) : 0;

        $dataView = [
            'daftarHasil' => $daftarHasil,
            'daftarPenjualan' => $daftarPenjualan,
            'sampahPenjualan' => $sampahPenjualan,
            'totalKg' => $totalKg,
            'hariMenyadap' => $hariMenyadap,
            'totalPendapatan' => $totalPendapatan,
            'rataRata' => $rataRata,
            'filterBulan' => $request->bulan,
            'filterTahun' => $request->tahun,
        ];

        return view('petani.riwayat', $dataView);
    }

    /**
     * Update data hasil sadapan
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $hasil = HasilSadapan::where('id_hasil', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $data = $request->validate([
            'tanggal' => 'required|date',
            'jumlah_kg' => 'required|numeric|min:0|max:9999.99',
            'catatan' => 'nullable|string|max:255',
        ]);

        $hasil->update($data);

        return redirect()->route('hasil-sadapan')
            ->with('success', 'Data hasil sadapan berhasil diperbarui.');
    }

    /**
     * Hapus data hasil sadapan
     */
    public function destroy(int $id): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $hasil = HasilSadapan::where('id_hasil', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $hasil->delete();

        return redirect()->route('hasil-sadapan')
            ->with('success', 'Data hasil sadapan berhasil dihapus.');
    }
}
