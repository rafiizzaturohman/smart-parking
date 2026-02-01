<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Parking;
use App\Models\ParkingSlot;
use Illuminate\Http\Request;

class ParkingController extends Controller
{
    public function rfidScan(Request $request)
    {
        if ($request->apikey !== config('services.esp.key')) {
            return response()->json(['status' => 'UNAUTHORIZED'], 401);
        }

        if (!$request->uid) {
            return response()->json(['status' => 'INVALID_UID'], 400);
        }

        // 🔑 NORMALISASI UID (INI PENTING)
        $uid = strtoupper(trim($request->uid));

        // 🧠 Simpan UID terakhir (frontend create)
        cache(['last_rfid_uid' => $uid], now()->addMinutes(5));

        // 🔍 Cari kartu
        $card = Card::whereRaw('UPPER(uid) = ?', [$uid])->first();

        // ❌ KARTU BARU
        if (!$card) {
            return response()->json([
                'status' => 'NEW_CARD',
                'uid' => $uid
            ]);
        }

        // 🔄 Parkir aktif?
        $activeParking = Parking::where('card_id', $card->id)
            ->where('status', 'active')
            ->first();

        if ($activeParking) {
            $activeParking->update([
                'time_out' => now(),
                'duration' => now()->diffInMinutes($activeParking->time_in),
                'status' => 'finished'
            ]);

            return response()->json(['status' => 'ALLOW_EXIT']);
        }

        Parking::create([
            'card_id' => $card->id,
            'time_in' => now(),
            'status' => 'active'
        ]);

        return response()->json(['status' => 'ALLOW_ENTRY']);
    }


    public function slotStatus(Request $request)
    {
        if ($request->apikey !== config('services.esp.key')) {
            return response()->json(['status' => 'UNAUTHORIZED'], 401);
        }

        $slot = ParkingSlot::findOrFail($request->slot_id);

        $slot->update([
            'occupied' => $request->occupied,
            'last_update' => now()
        ]);

        return response()->json(['status' => 'OK']);
    }
}
