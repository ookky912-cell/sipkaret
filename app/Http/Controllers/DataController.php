<?php

namespace App\Http\Controllers;

use App\Models\Cuaca;
use App\Models\HargaGetah;
use App\Models\HasilSadapan;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * Get price list and current trends from harga_getah table.
     */
    public function getHarga(): JsonResponse
    {
        $current = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->first();
        $history = HargaGetah::orderByDesc('tanggal')->orderByDesc('id_harga')->limit(10)->get();

        return response()->json([
            'current' => [
                'price' => $current?->harga_per_kg ?? 12000,
                'sumber' => $current?->sumber_harga ?? 'Pengepul',
                'tanggal' => $current?->tanggal ?? date('Y-m-d'),
            ],
            'history' => $history,
        ]);
    }

    /**
     * Get current weather and tapping recommendation from cuaca table.
     */
    public function getCuaca(): JsonResponse
    {
        $weather = Cuaca::with('rekomendasiNgaret')
            ->where('tanggal', now()->toDateString())
            ->first() ?? Cuaca::with('rekomendasiNgaret')->orderBy('tanggal', 'desc')->first();

        return response()->json([
            'lokasi' => $weather?->lokasi ?? 'Riau',
            'kondisi' => $weather?->kondisi_cuaca ?? 'cerah',
            'prakiraan_hujan' => $weather?->prakiraan_hujan ?? 10,
            'rekomendasi' => [
                'status' => $weather?->rekomendasiNgaret?->rekomendasi ?? 'sadap',
                'keterangan' => $weather?->rekomendasiNgaret?->keterangan ?? 'Waktu baik untuk menyadap',
            ],
        ]);
    }

    /**
     * Get harvest history and stats from hasil_sadapan table for the authenticated user only.
     */
    public function getSadapan(Request $request): JsonResponse
    {
        $sadapan = HasilSadapan::where('id_user', $request->user()->id_user)
            ->orderBy('tanggal', 'desc')
            ->limit(15)
            ->get();

        return response()->json([
            'data' => $sadapan,
            'total_kg' => $sadapan->sum('jumlah_kg'),
        ]);
    }

    /**
     * Store new harvest entry strictly for the authenticated user (prevents IDOR).
     */
    public function simpanSadapan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jumlah_kg' => 'required|numeric|min:0|max:9999.99',
            'catatan' => 'nullable|string|max:255',
        ]);

        $sadapan = HasilSadapan::updateOrCreate(
            [
                'id_user' => $request->user()->id_user,
                'tanggal' => $validated['tanggal'],
            ],
            [
                'jumlah_kg' => $validated['jumlah_kg'],
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Hasil sadapan berhasil disimpan',
            'data' => $sadapan,
        ], 201);
    }

    /**
     * Get summary stats.
     */
    public function getAdminStats(): JsonResponse
    {
        return response()->json([
            'total_petani' => User::whereIn('role', ['petani', 'user'])->count(),
            'total_pembeli' => User::where('role', 'pengepul')->count(),
            'total_sadapan_kg' => HasilSadapan::sum('jumlah_kg'),
            'total_penjualan_rp' => Penjualan::sum('total'),
        ]);
    }
}
