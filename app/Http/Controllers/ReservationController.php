<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    private function advanceQueue($bookId)
    {
        $next = DB::table('reservations')
            ->where('book_id', $bookId)
            ->where('status', 'pending')
            ->orderBy('reservation_date', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        if ($next) {
            DB::table('reservations')->where('id', $next->id)->update([
                'status' => 'ready_to_borrow',
                'updated_at' => now()
            ]);

            DB::table('books')->where('id', $bookId)->update([
                'available_copies' => 1,
                'status' => 'reserved',
                'updated_at' => now()
            ]);
        } else {
            DB::table('books')->where('id', $bookId)->update([
                'status' => 'available',
                'updated_at' => now()
            ]);
        }
    }

    public function reject($id)
    {
        $reservation = DB::table('reservations')->where('id', $id)->first();

        if (!$reservation) {
            return redirect()->back()->with('error', 'Reservation not found.');
        }

        $bookId = $reservation->book_id;
        $wasReady = $reservation->status == 'ready_to_borrow';

        DB::table('reservations')->where('id', $id)->delete();

        if ($wasReady) {
            $this->advanceQueue($bookId);
        }

        return redirect()->back()->with('success', 'Reservation cancelled.');
    }

    public function skipQueue($id)
    {
        $reservation = DB::table('reservations')->where('id', $id)->first();

        if (!$reservation) {
            return redirect()->back()->with('error', 'Reservation not found.');
        }

        $bookId = $reservation->book_id;

        DB::table('reservations')->where('id', $id)->update([
            'status' => 'skipped',
            'updated_at' => now()
        ]);

        $this->advanceQueue($bookId);

        return redirect()->back()->with('success', 'Queue skipped. Next reservation is now ready.');
    }

    public function markClaimed($id)
    {
        $reservation = DB::table('reservations')->where('id', $id)->first();

        if (!$reservation) {
            return redirect()->back()->with('error', 'Reservation not found.');
        }

        DB::table('reservations')->where('id', $id)->update([
            'status' => 'completed',
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Reservation marked as claimed.');
    }
}