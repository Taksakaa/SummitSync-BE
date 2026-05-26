<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RouteQuota;
use App\Models\Booking;
use Illuminate\Http\Request;

class QuotaController extends Controller
{
    // GET /api/quotas?date=2026-05-18
    // Ambil kuota semua jalur untuk tanggal tertentu
    public function index(Request $request)
    {
        $date = $request->query('date', today()->toDateString());

        $routeIds = ['selo', 'suwanting', 'wekas', 'cunthel', 'thekelan'];
        $maxQuota = 200;

        $result = [];
        foreach ($routeIds as $routeId) {
            // Auto-create kalau belum ada
            $quota = RouteQuota::firstOrCreate(
                ['route_id' => $routeId, 'date' => $date],
                ['max_quota' => $maxQuota]
            );

            // Hitung yang sudah booking CONFIRMED
            $booked = Booking::where('route_id', $routeId)
                ->where('hiking_date', $date)
                ->where('status', 'CONFIRMED')
                ->sum('total_people');

            $result[] = [
                'route_id'  => $routeId,
                'date'      => $date,
                'max_quota' => $quota->max_quota,
                'booked'    => $booked,
                'remaining' => max(0, $quota->max_quota - $booked),
            ];
        }

        return response()->json([
            'success' => true,
            'date'    => $date,
            'data'    => $result,
        ]);
    }

    // GET /api/quotas/{routeId}?date=2026-05-18
    // Kuota 1 jalur untuk tanggal tertentu
    public function show(Request $request, string $routeId)
    {
        $date = $request->query('date', today()->toDateString());
        $maxQuota = 200;

        $quota = RouteQuota::firstOrCreate(
            ['route_id' => $routeId, 'date' => $date],
            ['max_quota' => $maxQuota]
        );

        $booked = Booking::where('route_id', $routeId)
            ->where('hiking_date', $date)
            ->where('status', 'CONFIRMED')
            ->sum('total_people');

        return response()->json([
            'success' => true,
            'data'    => [
                'route_id'  => $routeId,
                'date'      => $date,
                'max_quota' => $quota->max_quota,
                'booked'    => $booked,
                'remaining' => max(0, $quota->max_quota - $booked),
            ],
        ]);
    }
}