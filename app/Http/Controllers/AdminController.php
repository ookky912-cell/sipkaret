<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\HasilSadapan;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard Administrator (monitoring Petani, Pembeli/Pengepul, Chat, dan Kontak).
     */
    public function index(): View
    {
        $totalPetani = User::whereIn('role', ['petani', 'user'])->count();
        $totalPengepul = User::where('role', 'pengepul')->count();
        $totalPengepulAktif = User::where('role', 'pengepul')->where('status_beli_aktif', true)->count();
        $totalSadapanKg = (float) HasilSadapan::sum('jumlah_kg');
        $totalPenjualanRp = (float) Penjualan::sum('total');
        $totalChatAktif = ChatConversation::count();
        $totalPesanChat = ChatMessage::count();

        $daftarPetani = User::whereIn('role', ['petani', 'user'])
            ->withCount('hasilSadapan')
            ->withSum('hasilSadapan as total_sadapan_kg', 'jumlah_kg')
            ->orderBy('id_user', 'desc')
            ->limit(8)
            ->get();

        $daftarPengepul = User::where('role', 'pengepul')
            ->withCount('pengepulConversations')
            ->orderByDesc('status_beli_aktif')
            ->orderByDesc('id_user')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'totalPetani' => $totalPetani,
            'totalPengepul' => $totalPengepul,
            'totalPengepulAktif' => $totalPengepulAktif,
            'totalSadapanKg' => $totalSadapanKg,
            'totalPenjualanRp' => $totalPenjualanRp,
            'totalChatAktif' => $totalChatAktif,
            'totalPesanChat' => $totalPesanChat,
            'daftarPetani' => $daftarPetani,
            'daftarPengepul' => $daftarPengepul,
        ]);
    }

    /**
     * Kelola Pengguna (pencarian, filter peran, ubah peran, dan hapus akun).
     */
    public function users(Request $request): View
    {
        $cari = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', ''));

        $users = User::query()
            ->when($cari !== '', function ($query) use ($cari): void {
                $query->where(function ($sub) use ($cari): void {
                    $sub->where('nama_lengkap', 'like', '%'.$cari.'%')
                        ->orWhere('email', 'like', '%'.$cari.'%')
                        ->orWhere('nama_usaha', 'like', '%'.$cari.'%')
                        ->orWhere('kabupaten', 'like', '%'.$cari.'%');
                });
            })
            ->when(in_array($roleFilter, ['petani', 'pengepul', 'admin'], true), function ($query) use ($roleFilter): void {
                if ($roleFilter === 'petani') {
                    $query->whereIn('role', ['petani', 'user']);
                } else {
                    $query->where('role', $roleFilter);
                }
            })
            ->orderBy('id_user', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'cari' => $cari,
            'roleFilter' => $roleFilter,
            'petaniCount' => User::whereIn('role', ['petani', 'user'])->count(),
            'pengepulCount' => User::where('role', 'pengepul')->count(),
            'adminCount' => User::where('role', 'admin')->count(),
        ]);
    }

    /**
     * Ubah peran akun pengguna (Petani / Pembeli-Pengepul / Admin) dengan proteksi anti-lockout diri sendiri.
     */
    public function updateUserRole(Request $request, int $id): RedirectResponse
    {
        if (Auth::id() === $id) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'string', 'in:petani,pengepul,admin'],
        ], [
            'role.in' => 'Pilihan peran tidak valid.',
        ]);

        $user = User::findOrFail($id);
        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('admin.users')
            ->with('success', "Peran '{$user->nama_lengkap}' berhasil diubah menjadi {$user->roleLabel()}.");
    }

    /**
     * Buka atau tutup sementara status lapak Pembeli / Pengepul untuk moderasi.
     */
    public function togglePengepulStatus(int $id): RedirectResponse
    {
        $user = User::where('role', 'pengepul')->findOrFail($id);
        $user->status_beli_aktif = ! ($user->status_beli_aktif ?? true);
        $user->save();

        $label = $user->status_beli_aktif ? 'dibuka kembali' : 'ditutup sementara';

        return redirect()->route('admin.users')
            ->with('success', "Status lapak '{$user->displayName()}' berhasil {$label}.");
    }

    /**
     * Hapus Pengguna dengan Method Spoofing DELETE dan Proteksi CSRF (Jobsheet 4 & 5)
     */
    public function destroyUser(int $id): RedirectResponse
    {
        // Proteksi self-deletion (admin tidak boleh menghapus akunnya sendiri)
        if (Auth::id() === $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user = User::findOrFail($id);

        if (Schema::hasTable('chat_messages') && Schema::hasTable('chat_conversations')) {
            $attachmentPaths = ChatMessage::query()
                ->whereNotNull('attachment_path')
                ->whereHas('conversation', function ($query) use ($user): void {
                    $query->where('petani_id', $user->id_user)
                        ->orWhere('pengepul_id', $user->id_user);
                })
                ->pluck('attachment_path');

            $disk = Storage::disk('local');
            foreach ($attachmentPaths as $path) {
                if ($path && $disk->exists((string) $path)) {
                    $disk->delete((string) $path);
                }
            }
        }

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', "Akun pengguna '{$user->nama_lengkap}' berhasil dihapus.");
    }
}
