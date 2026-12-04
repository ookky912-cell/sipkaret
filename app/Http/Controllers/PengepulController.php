<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\HargaGetah;
use App\Models\User;
use App\Services\HargaDaerahService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengepulController extends Controller
{
    /**
     * Beranda Pembeli / Pengepul: ringkasan singkat status lapak, harga aktif, pesan, dan petani terdaftar.
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        $userId = (int) $user->id_user;

        $totalPesanBelumDibaca = ChatMessage::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $userId)
            ->whereHas('conversation', function ($query) use ($userId): void {
                $query->where('pengepul_id', $userId);
            })
            ->count();

        $totalPercakapan = ChatConversation::query()
            ->where('pengepul_id', $userId)
            ->count();

        $totalPetaniTerdaftar = User::query()
            ->whereIn('role', ['petani', 'user'])
            ->count();

        return view('pengepul.dashboard', [
            'user' => $user,
            'totalPesanBelumDibaca' => $totalPesanBelumDibaca,
            'totalPercakapan' => $totalPercakapan,
            'totalPetaniTerdaftar' => $totalPetaniTerdaftar,
        ]);
    }

    /**
     * Menu khusus Harga & Lapak Pembeli: atur harga beli harian, status lapak, dan riwayat harga lapak sendiri.
     */
    public function harga(HargaDaerahService $hargaDaerahService): View
    {
        $user = Auth::user();
        $userId = (int) $user->id_user;

        $riwayatHargaSaya = HargaGetah::query()
            ->where(function ($query) use ($userId, $user): void {
                $query->where('id_user', $userId)
                    ->orWhere('sumber_harga', $user->displayName());
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id_harga')
            ->limit(15)
            ->get();

        return view('pengepul.harga', [
            'user' => $user,
            'daftarKabupaten' => $hargaDaerahService->daftarKabupatenPerProvinsi(),
            'riwayatHargaSaya' => $riwayatHargaSaya,
        ]);
    }

    /**
     * Perbarui harga beli getah harian, status buka/tutup pembelian, dan informasi lapak pengepul.
     */
    public function updateHarga(Request $request, HargaDaerahService $hargaDaerahService): RedirectResponse
    {
        $user = Auth::user();
        $kabupatenValid = array_keys($hargaDaerahService->daftarKabupaten());

        $data = $request->validate([
            'nama_usaha' => 'required|string|max:120',
            'harga_beli_per_kg' => 'required|numeric|min:1000|max:100000',
            'kabupaten' => ['required', 'string', 'max:100', 'in:'.implode(',', $kabupatenValid)],
            'alamat_lapak' => 'nullable|string|max:200',
            'catatan_pembelian' => 'nullable|string|max:255',
            'status_beli_aktif' => 'nullable|boolean',
        ], [
            'nama_usaha.required' => 'Nama lapak atau usaha pembeli wajib diisi.',
            'harga_beli_per_kg.required' => 'Harga beli per kg wajib diisi.',
            'harga_beli_per_kg.numeric' => 'Harga beli harus berupa angka.',
            'harga_beli_per_kg.min' => 'Harga beli minimal Rp 1.000/Kg.',
            'kabupaten.required' => 'Kabupaten wilayah operasional wajib dipilih.',
            'kabupaten.in' => 'Pilihan kabupaten tidak valid.',
        ]);

        $statusAktif = $request->boolean('status_beli_aktif');

        $user->update([
            'nama_usaha' => trim($data['nama_usaha']),
            'harga_beli_per_kg' => $data['harga_beli_per_kg'],
            'kabupaten' => $data['kabupaten'],
            'alamat_lapak' => ! empty($data['alamat_lapak'] ?? null) ? trim((string) $data['alamat_lapak']) : null,
            'catatan_pembelian' => ! empty($data['catatan_pembelian'] ?? null) ? trim((string) $data['catatan_pembelian']) : null,
            'status_beli_aktif' => $statusAktif,
        ]);

        HargaGetah::updateOrCreate(
            [
                'tanggal' => now('Asia/Jakarta')->toDateString(),
                'wilayah' => $data['kabupaten'],
                'sumber_harga' => $user->displayName(),
            ],
            [
                'id_user' => $user->id_user,
                'harga_per_kg' => $data['harga_beli_per_kg'],
            ]
        );

        return redirect()->route('pengepul.harga')
            ->with('success', 'Harga beli getah hari ini (Rp '.number_format((float) $data['harga_beli_per_kg'], 0, ',', '.').'/Kg) dan info lapak berhasil diperbarui.');
    }

    /**
     * Direktori Petani bagi Pengepul (menghormati pengaturan privasi profil masing-masing petani).
     */
    public function daftarPetani(Request $request, HargaDaerahService $hargaDaerahService): View
    {
        $user = Auth::user();
        $cari = trim((string) $request->query('q', ''));
        $kabupatenFilter = trim((string) $request->query('kabupaten', ''));
        $hanyaAdaGetah = $request->boolean('ada_getah');

        $daftarPetani = User::query()
            ->whereIn('role', ['petani', 'user'])
            ->withSum('hasilSadapan as total_sadapan_kg', 'jumlah_kg')
            ->withSum('penjualan as total_terjual_kg', 'jumlah_kg')
            ->withMax('hasilSadapan as terakhir_sadap', 'tanggal')
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('nama_lengkap', 'like', '%'.$cari.'%')
                        ->orWhere('kabupaten', 'like', '%'.$cari.'%');
                });
            })
            ->when($kabupatenFilter !== '', function ($query) use ($kabupatenFilter): void {
                $query->where('kabupaten', $kabupatenFilter);
            })
            ->when($hanyaAdaGetah, function ($query): void {
                $query->whereHas('hasilSadapan', function ($sub): void {
                    $sub->where('jumlah_kg', '>', 0);
                });
            })
            ->when($user->kabupaten && $kabupatenFilter === '', function ($query) use ($user): void {
                $query->orderByRaw('CASE WHEN kabupaten = ? THEN 0 ELSE 1 END', [$user->kabupaten]);
            })
            ->orderByRaw('COALESCE((SELECT SUM(jumlah_kg) FROM hasil_sadapan WHERE hasil_sadapan.id_user = users.id_user), 0) DESC')
            ->orderBy('nama_lengkap')
            ->paginate(12)
            ->withQueryString();

        $existingConversations = ChatConversation::where('pengepul_id', $user->id_user)
            ->pluck('id_conversation', 'petani_id');

        return view('pengepul.petani', [
            'user' => $user,
            'daftarPetani' => $daftarPetani,
            'existingConversations' => $existingConversations,
            'daftarKabupaten' => $hargaDaerahService->daftarKabupatenPerProvinsi(),
            'cari' => $cari,
            'kabupatenFilter' => $kabupatenFilter,
            'hanyaAdaGetah' => $hanyaAdaGetah,
        ]);
    }

    /**
     * Direktori Pembeli / Pengepul bagi Petani untuk membandingkan harga beli dan langsung membuka chat.
     */
    public function daftarPengepul(Request $request, HargaDaerahService $hargaDaerahService): View
    {
        $user = Auth::user();
        $cari = trim((string) $request->query('q', ''));
        $kabupatenFilter = trim((string) $request->query('kabupaten', ''));
        $hanyaBuka = $request->boolean('buka');

        $daftarPengepul = User::query()
            ->where('role', 'pengepul')
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('nama_usaha', 'like', '%'.$cari.'%')
                        ->orWhere('nama_lengkap', 'like', '%'.$cari.'%')
                        ->orWhere('kabupaten', 'like', '%'.$cari.'%')
                        ->orWhere('alamat_lapak', 'like', '%'.$cari.'%');
                });
            })
            ->when($kabupatenFilter !== '', function ($query) use ($kabupatenFilter): void {
                $query->where('kabupaten', $kabupatenFilter);
            })
            ->when($hanyaBuka, function ($query): void {
                $query->where('status_beli_aktif', true);
            })
            ->orderByDesc('status_beli_aktif')
            ->orderByDesc('harga_beli_per_kg')
            ->orderBy('nama_usaha')
            ->paginate(12)
            ->withQueryString();

        $existingConversations = ChatConversation::where('petani_id', $user->id_user)
            ->pluck('id_conversation', 'pengepul_id');

        $statistikDaerah = $hargaDaerahService->hitungStatistikDaerah();
        $hargaTertinggi = User::where('role', 'pengepul')
            ->where('status_beli_aktif', true)
            ->max('harga_beli_per_kg');

        return view('petani.pengepul', [
            'user' => $user,
            'daftarPengepul' => $daftarPengepul,
            'existingConversations' => $existingConversations,
            'daftarKabupaten' => $hargaDaerahService->daftarKabupatenPerProvinsi(),
            'statistikDaerah' => $statistikDaerah,
            'hargaTertinggi' => $hargaTertinggi ? (float) $hargaTertinggi : null,
            'cari' => $cari,
            'kabupatenFilter' => $kabupatenFilter,
            'hanyaBuka' => $hanyaBuka,
        ]);
    }
}
