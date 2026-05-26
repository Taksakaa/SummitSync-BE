<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class CancelExpiredBookings extends Command
{
    protected $signature = 'bookings:cancel-expired';
    protected $description = 'Cancel booking PENDING yang sudah lebih dari 10 menit';

    public function handle()
    {
        $expired = Booking::where('status', 'PENDING')
            ->where('created_at', '<=', Carbon::now()->subMinutes(10))
            ->get();

        $count = 0;
        foreach ($expired as $booking) {
            $booking->update(['status' => 'CANCELLED']);
            $count++;
        }

        $this->info("$count booking expired dibatalkan.");
        return Command::SUCCESS;
    }
}