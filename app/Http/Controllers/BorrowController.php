<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowController extends Controller
{
    private function updateUserPenaltyStatus($userId)
    {
        $unpaidCount = DB::table('penalties')
            ->where('user_id', $userId)
            ->where('status', 'unpaid')
            ->count();

        $user = DB::table('users')->where('id', $userId)->first();

        if (!$user) {
            return;
        }

        if ($user->account_status !== 'Deactivated') {
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'account_status' => $unpaidCount >= 5 ? 'Suspended' : 'Active',
                    'updated_at' => now()
                ]);
        }
    }

    public function index()
    {
        if (session('role') != 'admin') {
            return redirect()->route('login')->with('error', 'Admin access only.');
        }

        $requests = DB::table('borrows')
            ->join('users', 'borrows.user_id', '=', 'users.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select(
                'borrows.*',
                'users.name as member_name',
                'books.title as book_title'
            )
            ->whereIn('borrows.status', ['pending_borrow', 'return_requested'])
            ->orderBy('borrows.updated_at', 'desc')
            ->get();

        $reservations = DB::table('reservations')
            ->join('users', 'reservations.user_id', '=', 'users.id')
            ->join('books', 'reservations.book_id', '=', 'books.id')
            ->select(
                'reservations.*',
                'users.name as member_name',
                'books.title as book_title',
                'books.available_copies'
            )
           ->orderBy('reservations.book_id', 'asc')
->orderByRaw("CASE WHEN reservations.status = 'ready_to_borrow' THEN 0 ELSE 1 END")
->orderBy('reservations.reservation_date', 'asc')
->orderBy('reservations.id', 'asc')
            ->get();

      return view('admin.reservations', compact('requests', 'reservations'));
    }

    public function approveBorrow($id)
    {
        $borrow = DB::table('borrows')
            ->join('users', 'borrows.user_id', '=', 'users.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select(
                'borrows.*',
                'users.name as member_name',
                'users.account_status',
                'books.title as book_title',
                'books.available_copies'
            )
            ->where('borrows.id', $id)
            ->first();

        if (!$borrow) {
            return redirect()->back()->with('error', 'Borrow request not found.');
        }

        if ($borrow->account_status == 'Suspended' || $borrow->account_status == 'Deactivated') {
            DB::table('borrows')->where('id', $id)->update([
                'status' => 'rejected',
                'updated_at' => now()
            ]);

            return redirect()->back()->with('error', 'This member is suspended or deactivated. Borrow request rejected.');
        }

        if ($borrow->available_copies <= 0) {
            return redirect()->back()->with('error', 'No available copies left.');
        }

        DB::table('borrows')->where('id', $id)->update([
            'borrow_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'return_date' => null,
            'status' => 'borrowed',
            'updated_at' => now()
        ]);

        DB::table('reservations')
    ->where('user_id', $borrow->user_id)
    ->where('book_id', $borrow->book_id)
    ->where('status', 'ready_to_borrow')
    ->update([
        'status' => 'completed',
        'updated_at' => now()
    ]);

        $newCopies = $borrow->available_copies - 1;

        DB::table('books')->where('id', $borrow->book_id)->update([
            'available_copies' => $newCopies,
            'status' => $newCopies > 0 ? 'available' : 'unavailable',
            'updated_at' => now()
        ]);

        DB::table('activity_logs')->insert([
            'activity' => $borrow->member_name . ' borrowed "' . $borrow->book_title . '" due on ' . now()->addDays(7)->toDateString(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Borrow request approved.');
    }

    public function rejectBorrow($id)
    {
        $borrow = DB::table('borrows')
            ->join('users', 'borrows.user_id', '=', 'users.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select('borrows.*', 'users.name as member_name', 'books.title as book_title')
            ->where('borrows.id', $id)
            ->first();

        if (!$borrow) {
            return redirect()->back()->with('error', 'Borrow request not found.');
        }

        DB::table('borrows')->where('id', $id)->update([
            'status' => 'rejected',
            'updated_at' => now()
        ]);

$readyReservation = DB::table('reservations')
    ->where('user_id', $borrow->user_id)
    ->where('book_id', $borrow->book_id)
    ->where('status', 'ready_to_borrow')
    ->first();

if ($readyReservation) {
    DB::table('books')
        ->where('id', $borrow->book_id)
        ->update([
            'available_copies' => 1,
            'status' => 'reserved',
            'updated_at' => now()
        ]);
}

        DB::table('activity_logs')->insert([
            'activity' => 'Admin rejected borrow request of ' . $borrow->member_name . ' for "' . $borrow->book_title . '"',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Borrow request rejected.');
    }

   public function confirmReturn($id)
{
    $borrow = DB::table('borrows')
        ->join('users', 'borrows.user_id', '=', 'users.id')
        ->join('books', 'borrows.book_id', '=', 'books.id')
        ->select(
            'borrows.*',
            'users.name as member_name',
            'books.title as book_title',
            'books.available_copies'
        )
        ->where('borrows.id', $id)
        ->first();

    if (!$borrow) {
        return redirect()->back()->with('error', 'Return request not found.');
    }

    $returnDate = now()->toDateString();

    DB::table('borrows')->where('id', $id)->update([
        'return_date' => $returnDate,
        'status' => 'returned',
        'updated_at' => now()
    ]);

    $nextReservation = DB::table('reservations')
        ->where('book_id', $borrow->book_id)
        ->where('status', 'pending')
        ->orderBy('reservation_date', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    if ($nextReservation) {
        DB::table('reservations')->where('id', $nextReservation->id)->update([
            'status' => 'ready_to_borrow',
            'updated_at' => now()
        ]);

        DB::table('books')->where('id', $borrow->book_id)->update([
            'available_copies' => 1,
            'status' => 'reserved',
            'updated_at' => now()
        ]);
    } else {
        DB::table('books')->where('id', $borrow->book_id)->update([
            'available_copies' => $borrow->available_copies + 1,
            'status' => 'available',
            'updated_at' => now()
        ]);
    }

    return redirect()->back()->with('success', 'Return confirmed.');
}

   public function flagIssue(Request $request, $id)
{
    $request->validate([
        'reason' => 'required|string|max:255',
        'amount' => 'required|numeric|min:1'
    ]);

    $borrow = DB::table('borrows')
        ->join('users', 'borrows.user_id', '=', 'users.id')
        ->join('books', 'borrows.book_id', '=', 'books.id')
        ->select(
            'borrows.*',
            'users.name as member_name',
            'books.title as book_title',
            'books.available_copies'
        )
        ->where('borrows.id', $id)
        ->first();

    if (!$borrow) {
        return redirect()->back()->with('error', 'Return request not found.');
    }

    DB::table('borrows')->where('id', $id)->update([
        'return_date' => now()->toDateString(),
        'status' => 'issue_flagged',
        'updated_at' => now()
    ]);

    DB::table('penalties')->insert([
        'borrow_id' => $borrow->id,
        'user_id' => $borrow->user_id,
        'reason' => $request->reason,
        'amount' => $request->amount,
        'status' => 'unpaid',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    $this->updateUserPenaltyStatus($borrow->user_id);

    $nextReservation = DB::table('reservations')
        ->where('book_id', $borrow->book_id)
        ->where('status', 'pending')
        ->orderBy('reservation_date', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    if ($nextReservation) {
        DB::table('reservations')
            ->where('id', $nextReservation->id)
            ->update([
                'status' => 'ready_to_borrow',
                'updated_at' => now()
            ]);

        DB::table('books')
            ->where('id', $borrow->book_id)
            ->update([
                'available_copies' => 1,
                'status' => 'reserved',
                'updated_at' => now()
            ]);
    } else {
        $newCopies = $borrow->available_copies + 1;

        DB::table('books')->where('id', $borrow->book_id)->update([
            'available_copies' => $newCopies,
            'status' => 'available',
            'updated_at' => now()
        ]);
    }

    DB::table('activity_logs')->insert([
        'activity' => 'Admin flagged issue for ' . $borrow->member_name . ' on "' . $borrow->book_title . '" - ' . $request->reason,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->back()->with('success', 'Issue flagged and penalty added.');
}
}