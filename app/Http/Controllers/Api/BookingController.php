<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    // GET /api/bookings
    public function index()
{
    $bookings = Booking::with('members')
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'data' => $bookings,
    ]);
}

    // GET /api/bookings/{id}
    public function show($id)
{
    $booking = Booking::with('members')
        ->where('id', $id)
        ->where('user_id', auth()->id())
        ->first();

    if (!$booking) {
        return response()->json([
            'success' => false,
            'message' => 'Booking tidak ditemukan',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $booking,
    ]);
}

    // POST /api/bookings
    public function store(Request $request)
    {
        $request->validate([
            'route_name'       => 'required|string',
            'route_id'         => 'required|string',
            'hiking_date'      => 'required|date',
            'leader_name'      => 'required|string',
            'leader_id_number' => 'required|string',
            'leader_phone'     => 'required|string',
            'leader_email'     => 'required|email',
            'total_people'     => 'required|integer|min:1|max:20',
            'price_per_person' => 'required|integer',
            'members'          => 'nullable|array',
            'members.*.name'   => 'required_with:members|string',
        ]);

        // Generate booking code: SMB-YYYYMMDD-XXXX
        $date  = Carbon::now()->format('Ymd');
        $last = Booking::whereDate('created_at', today())->max('id');
        $count = $last ? (Booking::whereDate('created_at', today())
            ->where('id', $last)->value('id') % 10000) + 1 : 1;
        $code  = 'SMB-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $booking = Booking::create([
            'user_id'          => $request->user()->id,
            'booking_code'     => $code,
            'route_name'       => $request->route_name,
            'route_id'         => $request->route_id,
            'hiking_date'      => $request->hiking_date,
            'leader_name'      => $request->leader_name,
            'leader_id_number' => $request->leader_id_number,
            'leader_phone'     => $request->leader_phone,
            'leader_email'     => $request->leader_email,
            'total_people'     => $request->total_people,
            'price_per_person' => $request->price_per_person,
            'total_price'      => $request->price_per_person * $request->total_people,
            'status'           => 'PENDING',
        ]);

        if ($request->has('members') && is_array($request->members)) {
            foreach ($request->members as $member) {
                $booking->members()->create([
                    'name'      => $member['name'],
                    'id_number' => $member['id_number'] ?? null,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data'    => $booking->load('members'),
        ], 201);
    }

    // PATCH /api/bookings/{id}/pay
    public function pay($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        if ($booking->status === 'CONFIRMED') {
            return response()->json([
                'success' => false,
                'message' => 'Booking sudah dikonfirmasi sebelumnya',
            ], 400);
        }

        $booking->update(['status' => 'CONFIRMED']);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran dikonfirmasi!',
            'data'    => $booking->load('members'),
        ]);
    }

    // DELETE /api/bookings/{id}
    public function destroy($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dihapus',
        ]);
    }
}
