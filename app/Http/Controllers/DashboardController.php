<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\Parking;
use App\Models\DhtReading; // Tambahkan model sensor

class DashboardController extends Controller
{
    public function index()
    {
        $slot = ParkingSlot::first();
        $activeParking = Parking::with('card')
            ->where('status', 'active')
            ->first();

        // Ambil data sensor terbaru
        $latestSensorData = DhtReading::orderBy('updated_at', 'desc')->first();
        
        // Ambil history sensor (10 data terbaru)
        $sensorHistory = DhtReading::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'slot', 
            'activeParking', 
            'latestSensorData',
            'sensorHistory'
        ));
    }

    // Untuk AJAX polling
    public function slotStatus()
    {
        $slot = ParkingSlot::first();
        $activeParking = Parking::with('card')
            ->where('status', 'active')
            ->first();

        // Ambil data sensor terbaru untuk response JSON
        $latestSensorData = DhtReading::orderBy('updated_at', 'desc')->first();
        
        // Ambil history sensor untuk response JSON (opsional)
        $sensorHistory = DhtReading::orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function($item) {
                return [
                    'time' => $item->created_at->format('H:i:s'),
                    'temperature' => $item->temperature,
                    'humidity' => $item->humidity,
                ];
            });

        return response()->json([
            // Data parking
            'occupied' => $slot?->occupied,
            'card_uid' => $activeParking?->card?->uid,
            'time_in' => $activeParking?->time_in?->format('H:i:s'),
            'duration' => $activeParking
                ? now()->diffInMinutes($activeParking->time_in)
                : null,
            
            // Data sensor DHT22
            'temperature' => $latestSensorData?->temperature,
            'humidity' => $latestSensorData?->humidity,
            'sensor_updated_at' => $latestSensorData?->updated_at?->format('Y-m-d H:i:s'),
            'sensor_updated_relative' => $latestSensorData?->updated_at?->diffForHumans(),
            'sensor_history' => $sensorHistory,
        ]);
    }
    
    // API endpoint khusus untuk data sensor saja (opsional)
    public function sensorData()
    {
        $latestSensorData = DhtReading::orderBy('updated_at', 'desc')->first();
        
        if (!$latestSensorData) {
            return response()->json([
                'message' => 'No sensor data available'
            ], 404);
        }
        
        // Ambil history sensor
        $sensorHistory = DhtReading::orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'time' => $item->created_at->format('H:i:s'),
                    'date' => $item->created_at->format('Y-m-d'),
                    'temperature' => $item->temperature,
                    'humidity' => $item->humidity,
                    'created_at' => $item->created_at->toIso8601String(),
                ];
            });
        
        return response()->json([
            'current' => [
                'temperature' => $latestSensorData->temperature,
                'humidity' => $latestSensorData->humidity,
                'updated_at' => $latestSensorData->updated_at->format('Y-m-d H:i:s'),
                'updated_at_relative' => $latestSensorData->updated_at->diffForHumans(),
                'is_recent' => $latestSensorData->updated_at->diffInMinutes(now()) < 5,
            ],
            'history' => $sensorHistory,
            'stats' => [
                'avg_temperature' => DhtReading::avg('temperature'),
                'avg_humidity' => DhtReading::avg('humidity'),
                'max_temperature' => DhtReading::max('temperature'),
                'min_temperature' => DhtReading::min('temperature'),
                'total_readings' => DhtReading::count(),
            ]
        ]);
    }
    
    // Endpoint untuk mendapatkan chart data (opsional)
    public function sensorChartData()
    {
        $data = DhtReading::orderBy('created_at', 'desc')
            ->take(20)
            ->get()
            ->reverse() // Untuk urutan ascending di chart
            ->map(function($item) {
                return [
                    'x' => $item->created_at->format('H:i'),
                    'temperature' => $item->temperature,
                    'humidity' => $item->humidity,
                ];
            });
            
        return response()->json($data);
    }
}