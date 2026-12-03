<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourierPerformanceController extends Controller
{
    private array $courierNames = [
        1  => 'ID Express',
        2  => 'JNT Cargo',
        3  => 'JNE',
        4  => 'JNT Express',
        5  => 'Ninja Express',
        6  => 'SiCepat',
        7  => 'SAP',
        8  => 'Anteraja',
        10 => 'Ninja Cargo',
        14 => 'Lion Parcel',
        15 => 'SPX',
        16 => 'SiCepat',
    ];

    public function index(Request $request)
    { 
        // Halaman pertama tidak menjalankan query rating.
        $couriers = collect();
        $hasSearched = false;

        $originText = '';
        $destinationText = '';

        // Hanya jalankan pencarian jika kedua ID dikirim.
        if (
            $request->filled('origin_id') ||
            $request->filled('destination_id')
        ) {
            $validated = $request->validate([
                'origin_id' => [
                    'required',
                    'integer',
                    'exists:master_wilayah,id',
                ],
                'destination_id' => [
                    'required',
                    'integer',
                    'exists:master_wilayah,id',
                ],
            ]);

            $originId = (int) $validated['origin_id'];
            $destinationId = (int) $validated['destination_id'];

            // Ambil nama wilayah untuk ditampilkan kembali.
            $origin = DB::table('master_wilayah')
                ->where('id', $originId)
                ->first();

            $destination = DB::table('master_wilayah')
                ->where('id', $destinationId)
                ->first();

            $originText = $origin->kecamatan . ', ' . $origin->kota;

            $destinationText =
                $destination->kecamatan . ', ' . $destination->kota;

            // Jalankan query rating khusus rute yang dipilih.
           // Ambil data rating dari Materialized View berdasarkan rute.
            $ratings = $this->getCourierRatings(
                $originId,
                $destinationId
            )->keyBy('courier_id');

            // Tampilkan seluruh courier berdasarkan daftar courierNames.
            $couriers = collect($this->courierNames)->map(
                function ($courierName, $courierId) use (
                    $ratings,
                    $origin,
                    $destination
                ) {

                    // Cari data rating courier berdasarkan ID.
                    $rating = $ratings->get($courierId);

                    // Jika courier memiliki data pada rute tersebut.
                    if ($rating) {
                        $rating->courier_name = $courierName;

                        return $rating;
                    }

                    // Jika courier tidak memiliki data, berikan nilai default.
                    return (object) [
                        'courier_id' => $courierId,
                        'courier_name' => $courierName,

                        'origin' => $origin->kota,
                        'origin_kecamatan' => $origin->kecamatan,

                        'destination' => $destination->kota,
                        'destination_kecamatan' => $destination->kecamatan,

                        'rate_star' => 0,
                    ];
                }
            )->values();

            $hasSearched = true;
        }

        return view('courier-performance', [
            'couriers' => $couriers,
            'courierNames' => $this->courierNames,
            'hasSearched' => $hasSearched,
            'originText' => $originText,
            'destinationText' => $destinationText,
        ]);
    }

  
private function getCourierRatings(
    int $originId,
    int $destinationId
) {
    return DB::table('mv_courier_performance')
        ->where('sender_addr_id', $originId)
        ->where('receiver_addr_id', $destinationId)
        ->orderBy('courier_id')
        ->get();
}

}
