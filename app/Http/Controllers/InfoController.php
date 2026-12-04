<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    /**
     * Halaman 6: Tentang Kami
     * Menjelaskan SIPKaret, tujuan, dan manfaatnya bagi petani karet
     */
    public function tentang(): View
    {
        return view('public.tentang');
    }

    /**
     * Halaman 7: Panduan Penggunaan
     * Menjelaskan panduan langkah demi langkah cara menggunakan fitur website
     */
    public function panduan(): View
    {
        return view('public.panduan');
    }

    /**
     * Halaman 8: Kontak Kami
     * Menampilkan informasi layanan dan formulir pesan yang berfungsi
     */
    public function kontak(): View
    {
        return view('public.kontak');
    }

    /**
     * Simpan pesan dari formulir kontak
     */
    public function kirimKontak(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kontak' => 'required|string|max:100',
            'subjek' => 'nullable|string|max:150',
            'pesan' => 'required|string|max:2000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'kontak.required' => 'Nomor WhatsApp atau Email wajib diisi.',
            'pesan.required' => 'Isi pesan tidak boleh kosong.',
        ]);

        Kontak::create([
            'nama' => $validated['nama'],
            'kontak' => $validated['kontak'],
            'subjek' => $validated['subjek'] ?? 'Pertanyaan Umum',
            'pesan' => $validated['pesan'],
            'created_at' => now(),
        ]);

        return redirect()->route('kontak')
            ->with('success', 'Pesan Anda berhasil dikirim! Tim layanan SIPKaret akan segera menindaklanjuti.');
    }
}
