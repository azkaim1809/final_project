
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\CourierPerformanceController;


Route::get('/', [CourierPerformanceController::class, 'index'])
    ->name('courier-performance');

// =========================================
// API AUTOCOMPLETE WILAYAH
// =========================================

Route::get('/api/wilayah', function (Request $request) {

    // Ambil keyword dari parameter URL
    $keyword = trim($request->query('q', ''));

    // Validasi minimal 4 karakter
    if (mb_strlen($keyword) < 4) {
        return response()->json([
            'success' => false,
            'message' => 'Masukkan minimal 4 karakter untuk mencari wilayah.',
            'data' => []
        ]);
    }

    try {

        // Cari wilayah berdasarkan kecamatan atau kota
        $wilayah = DB::table('master_wilayah')
            ->select('id', 'propinsi', 'kota', 'kecamatan')
            ->where(function ($query) use ($keyword) {
                $query->where('kecamatan', 'ILIKE', "%{$keyword}%")
                      ->orWhere('kota', 'ILIKE', "%{$keyword}%");
            })
            ->orderBy('kota')
            ->orderBy('kecamatan')
            ->limit(8)
            ->get();

        // Jika data tidak ditemukan
        if ($wilayah->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Wilayah tidak ditemukan. Periksa kembali nama wilayah.',
                'data' => []
            ]);
        }

        // Jika data berhasil ditemukan
        return response()->json([
            'success' => true,
            'message' => 'Data wilayah berhasil ditemukan.',
            'data' => $wilayah
        ]);

    } catch (\Throwable $error) {

        // Simpan detail error ke log Laravel
        Log::error('Gagal mencari wilayah: ' . $error->getMessage());

        // Kirim pesan error kepada frontend
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengambil data wilayah. Silakan coba lagi.',
            'data' => []
        ], 500);
    }
});
