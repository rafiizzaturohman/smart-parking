<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DhtReading;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function dhtUpdate(Request $request)
    {
        // ✅ API Key check
        if ($request->apikey !== config('services.esp.key')) {
            return response()->json(['status' => 'UNAUTHORIZED'], 401);
        }

        // 🔍 Validasi data
        $request->validate([
            'temperature' => 'required|numeric',
            'humidity'    => 'required|numeric',
        ]);

        // 📝 Cari record pertama berdasarkan created_at
        $firstRecord = DhtReading::orderBy('created_at', 'asc')->first();

        if ($firstRecord) {
            // Update record pertama
            $firstRecord->update([
                'temperature' => $request->temperature,
                'humidity'    => $request->humidity,
            ]);
            
            $recordId = $firstRecord->id;
        } else {
            // Buat record baru jika tidak ada
            $newRecord = DhtReading::create([
                'temperature' => $request->temperature,
                'humidity'    => $request->humidity,
            ]);
            
            $recordId = $newRecord->id;
        }

        return response()->json([
            'status' => 'OK',
            'temperature' => $request->temperature,
            'humidity'    => $request->humidity,
            'record_id'   => $recordId,
        ]);
    }
}