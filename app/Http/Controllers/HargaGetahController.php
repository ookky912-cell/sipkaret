<?php

namespace App\Http\Controllers;

use App\Models\HargaGetah;
use App\Models\Penjualan;
use App\Models\User;
use App\Services\HargaDaerahService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HargaGetahController extends Controller
{
    /**
     * Tampilkan harga jual pribadi petani, statistik harga per daerah dari laporan petani, dan transaksi penjualan.
     */
    public function index(HargaDaerahService $hargaDaerahService): View
    {
        $user = Auth::user();
        $userId = $user?->id_user;

        // 1. Transaksi penjualan milik user (pribadi per akun)
        $daftarPenjualan = $userId
            ? Penjualan::where('id_user', $userId)
                ->with('hargaGetah')
                ->orderBy('tanggal_jual', 'desc')
                ->orderBy('id_penjualan', 'desc')
                ->get()
            : collect();

        $penjualanTerakhir = $userId ? $hargaDaerahService->hargaTerakhirUser($userId) : null;
        $totalVolumeTerjual = $daftarPenjualan->sum('jumlah_kg');
        $totalPendapatan = $daftarPenjualan->sum('total');

        // 2. Statistik harga nyata per daerah dari laporan penjualan petani (30 hari terakhir)
        $statistikDaerah = $hargaDaerahService->hitungStatistikDaerah();

        // 3. Perbandingan harga jual terakhir petani dengan median daerahnya
        $perbandinganDaerah = $hargaDaerahService->perbandinganDenganDaerah(
            $penjualanTerakhir,
            $user?->kabupaten,
            $statistikDaerah
        );

        // 4. Nilai default pengisian form penjualan agar praktis
        $hargaDaerahUser = $user?->kabupaten
            ? $statistikDaerah->firstWhere('kabupaten', $user->kabupaten)
            : null;
        $hargaAcuanDb = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->first();

        $hargaDefaultInput = (int) round(
            $penjualanTerakhir?->harga_per_kg
            ?? $hargaDaerahUser['median']
            ?? $statistikDaerah->first()['median']
            ?? $hargaAcuanDb?->harga_per_kg
            ?? 12000
        );

        // 5. Harga beli aktif yang ditetapkan langsung oleh masing-masing pengepul per daerah
        $hargaPembeliAktif = User::query()
            ->where('role', 'pengepul')
            ->where('status_beli_aktif', true)
            ->whereNotNull('harga_beli_per_kg')
            ->orderByDesc('harga_beli_per_kg')
            ->get();

        // 6. Riwayat harga tercatat
        $riwayatHarga = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->limit(15)->get();

        return view('petani.harga-getah', [
            'user' => $user,
            'penjualanTerakhir' => $penjualanTerakhir,
            'perbandinganDaerah' => $perbandinganDaerah,
            'statistikDaerah' => $statistikDaerah,
            'hargaPembeliAktif' => $hargaPembeliAktif,
            'hargaDefaultInput' => $hargaDefaultInput,
            'riwayatHarga' => $riwayatHarga,
            'daftarPenjualan' => $daftarPenjualan,
            'totalVolumeTerjual' => $totalVolumeTerjual,
            'totalKgTerjual' => $totalVolumeTerjual,
            'totalPendapatan' => $totalPendapatan,
            'periodeHari' => HargaDaerahService::PERIODE_HARI,
        ]);
    }

    /**
     * Simpan referensi harga acuan (khusus Administrator).
     */
    public function storeHarga(Request $request): RedirectResponse
    {
        if (! Auth::user()?->isAdmin()) {
            abort(403, 'Hanya administrator yang dapat memperbarui harga acuan.');
        }

        $data = $request->validate([
            'tanggal' => 'required|date',
            'harga_per_kg' => 'required|numeric|min:100',
            'sumber_harga' => 'nullable|string|max:100',
        ], [
            'tanggal.required' => 'Tanggal harga wajib diisi.',
            'harga_per_kg.required' => 'Harga per kg wajib diisi.',
            'harga_per_kg.numeric' => 'Harga harus berupa angka.',
        ]);

        $sumber = ! empty($data['sumber_harga']) ? $data['sumber_harga'] : 'Admin SIPKaret';

        HargaGetah::updateOrCreate(
            [
                'tanggal' => $data['tanggal'],
                'sumber_harga' => $sumber,
            ],
            [
                'harga_per_kg' => $data['harga_per_kg'],
            ]
        );

        return redirect()->route('harga-jual')
            ->with('success', 'Referensi harga getah berhasil disimpan.');
    }

    /**
     * Simpan catatan transaksi penjualan getah baru (pribadi petani, sekaligus menyumbang statistik daerah).
     */
    public function storePenjualan(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        $data = $request->validate([
            'tanggal_jual' => 'required|date',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'harga_per_kg' => 'required|numeric|min:100',
            'nama_pembeli' => 'nullable|string|max:100',
        ], [
            'tanggal_jual.required' => 'Tanggal penjualan wajib diisi.',
            'jumlah_kg.required' => 'Jumlah getah (kg) wajib diisi.',
            'harga_per_kg.required' => 'Harga per kg wajib diisi.',
        ]);

        $total = $data['jumlah_kg'] * $data['harga_per_kg'];

        Penjualan::create([
            'id_user' => $userId,
            'id_harga' => null,
            'tanggal_jual' => $data['tanggal_jual'],
            'jumlah_kg' => $data['jumlah_kg'],
            'harga_per_kg' => $data['harga_per_kg'],
            'nama_pembeli' => $data['nama_pembeli'] ?? null,
            'total' => $total,
        ]);

        return redirect()->route('harga-jual')
            ->with('success', 'Data penjualan getah berhasil disimpan.');
    }

    /**
     * Perbarui data transaksi penjualan getah.
     */
    public function updatePenjualan(Request $request, int $id): RedirectResponse
    {
        $userId = Auth::id();
        $penjualan = Penjualan::where('id_penjualan', $id)
            ->where('id_user', $userId)
            ->firstOrFail();

        $data = $request->validate([
            'tanggal_jual' => 'required|date',
            'jumlah_kg' => 'required|numeric|min:0.01',
            'harga_per_kg' => 'required|numeric|min:100',
            'nama_pembeli' => 'nullable|string|max:100',
        ]);

        $total = $data['jumlah_kg'] * $data['harga_per_kg'];

        $penjualan->update([
            'tanggal_jual' => $data['tanggal_jual'],
            'jumlah_kg' => $data['jumlah_kg'],
            'harga_per_kg' => $data['harga_per_kg'],
            'nama_pembeli' => $data['nama_pembeli'] ?? null,
            'total' => $total,
        ]);

        return redirect()->route('harga-jual')
            ->with('success', 'Data penjualan getah berhasil diperbarui.');
    }

    /**
     * Pindahkan catatan transaksi penjualan ke Sampah (Soft Delete — dapat dibatalkan / dipulihkan 30 hari).
     */
    public function destroyPenjualan(Request $request, int $id): RedirectResponse
    {
        $userId = Auth::id();
        $penjualan = Penjualan::where('id_penjualan', $id)
            ->where('id_user', $userId)
            ->firstOrFail();

        $label = number_format((float) $penjualan->jumlah_kg, 1, ',', '.').' Kg ('.Carbon::parse($penjualan->tanggal_jual)->locale('id')->isoFormat('D MMM Y').')';
        $penjualan->delete();

        $redirectTo = str_contains((string) $request->headers->get('referer'), 'riwayat')
            ? route('riwayat')
            : route('harga-jual');

        return redirect($redirectTo)
            ->with('success', 'Catatan penjualan dipindahkan ke Sampah.')
            ->with('undo_penjualan_id', $penjualan->id_penjualan)
            ->with('undo_penjualan_label', $label);
    }

    /**
     * Pulihkan transaksi penjualan dari Sampah (Undo / Recovery).
     */
    public function restorePenjualan(int $id): RedirectResponse
    {
        $userId = Auth::id();
        $penjualan = Penjualan::onlyTrashed()
            ->where('id_penjualan', $id)
            ->where('id_user', $userId)
            ->firstOrFail();

        $penjualan->restore();

        return redirect()->route('riwayat')
            ->with('success', 'Catatan penjualan berhasil dipulihkan kembali ke riwayat Anda.');
    }

    /**
     * Hapus permanen catatan penjualan dari Sampah.
     */
    public function forceDestroyPenjualan(int $id): RedirectResponse
    {
        $userId = Auth::id();
        $penjualan = Penjualan::onlyTrashed()
            ->where('id_penjualan', $id)
            ->where('id_user', $userId)
            ->firstOrFail();

        $penjualan->forceDelete();

        return redirect()->route('riwayat')
            ->with('success', 'Catatan penjualan telah dihapus permanen dari Sampah.');
    }
}
