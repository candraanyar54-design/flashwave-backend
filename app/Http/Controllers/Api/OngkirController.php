<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OngkirController extends Controller
{
    /**
     * List courier (dummy)
     */
    public function couriers()
    {
        return response()->json([
            'success' => true,
            'data' => [
                [
                    'code' => 'jne',
                    'name' => 'JNE'
                ],
                [
                    'code' => 'jnt',
                    'name' => 'J&T'
                ],
                [
                    'code' => 'sicepat',
                    'name' => 'SiCepat'
                ]
            ]
        ]);
    }

    /**
     * Check ongkir (dummy)
     */
    public function check(Request $request)
    {
        $request->validate([
            'courier' => 'required',
            'weight'  => 'required|numeric'
        ]);

        // ongkir dummy (bebas kamu mau statis atau logika sederhana)
        $cost = 20000;

        return response()->json([
            'success' => true,
            'data' => [
                'courier' => $request->courier,
                'service' => 'REG',
                'cost'    => $cost,
                'etd'     => '2-3 hari'
            ]
        ]);
    }
}
