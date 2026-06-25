<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    private function getCurrentUser()
    {
        return DB::table('users')
            ->where('id', session('user_id'))
            ->first();
    }

    private function accountBlockedResponse()
    {
        $user = $this->getCurrentUser();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if ($user->account_status == 'Suspended') {
            return redirect()->back()->with('error', 'Your account is suspended because you have 5 unpaid penalties. Please pay your penalties first.');
        }

        if ($user->account_status == 'Deactivated') {
            return redirect()->back()->with('error', 'Your account is deactivated. Please contact the library administrator.');
        }

        return null;
    }

  public function dashboard()
{
    $userId = session('user_id');
    $user = $this->getCurrentUser();

    $totalBooks = DB::table('books')->count();

    $borrowedBooks = DB::table('borrows')
        ->where('user_id', $userId)
        ->where('status', 'borrowed')
        ->count();

    $reservedBooks = DB::table('reservations')
        ->where('user_id', $userId)
        ->whereIn('status', ['pending', 'ready_to_borrow'])
        ->count();

    $overdueBooks = DB::table('borrows')
        ->where('user_id', $userId)
        ->where('status', 'borrowed')
        ->where('due_date', '<', now()->toDateString())
        ->whereNull('return_date')
        ->count();

    $totalPenalty = DB::table('penalties')
        ->where('user_id', $userId)
        ->where('status', 'unpaid')
        ->sum('amount');

    $monthlyBorrowCounts = DB::table('borrows')
        ->selectRaw('MONTH(borrow_date) as month, COUNT(*) as total')
        ->where('user_id', $userId)
        ->whereNotNull('borrow_date')
        ->whereYear('borrow_date', now()->year)
        ->whereIn('status', [
            'pending_borrow',
            'borrowed',
            'return_requested',
            'returned'
        ])
        ->groupByRaw('MONTH(borrow_date)')
        ->pluck('total', 'month');

    $months = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'May',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Aug',
        9 => 'Sep',
        10 => 'Oct',
        11 => 'Nov',
        12 => 'Dec',
    ];

    $chartData = [];

    foreach ($months as $number => $name) {

        $chartData[] = [
            'month' => $name,
            'total' => $monthlyBorrowCounts[$number] ?? 0,
        ];
    }

    $maxBorrowCount = collect($chartData)->max('total');

    if ($maxBorrowCount == 0) {
        $maxBorrowCount = 1;
    }

    foreach ($chartData as $key => $month) {

        $height = ($month['total'] / $maxBorrowCount) * 220;

        if ($height < 2) {
            $height = 2;
        }

        $chartData[$key]['height'] = $height;
    }

    return view('user.dashboard', compact(
        'totalBooks',
        'borrowedBooks',
        'reservedBooks',
        'overdueBooks',
        'totalPenalty',
        'user',
        'chartData'
    ));
}
    public function catalog()
{
    $user = $this->getCurrentUser();

    $query = DB::table('books')
        ->leftJoin('categories', 'books.category_id', '=', 'categories.id')
        ->select('books.*', 'categories.category_name');

    if (request('search')) {
        $search = request('search');

        $query->where(function ($q) use ($search) {
            $q->where('books.title', 'like', '%' . $search . '%')
              ->orWhere('books.author', 'like', '%' . $search . '%')
              ->orWhere('categories.category_name', 'like', '%' . $search . '%');
        });
    }

    if (request('category_id')) {
        $query->where('books.category_id', request('category_id'));
    }

    $books = $query->orderBy('books.title', 'asc')->get();

    $categories = DB::table('categories')
        ->orderBy('category_name', 'asc')
        ->get();

    return view('user.catalog', compact('books', 'user', 'categories'));
}
public function borrowRequest($book_id)
{
    $blocked = $this->accountBlockedResponse();

    if ($blocked) {
        return $blocked;
    }

    $userId = session('user_id');

    $book = DB::table('books')->where('id', $book_id)->first();

    if (!$book) {
        return redirect()->back()->with('error', 'Book not found.');
    }

    // Check if someone in the reservation queue currently has priority
    $readyReservation = DB::table('reservations')
        ->where('book_id', $book_id)
        ->where('status', 'ready_to_borrow')
        ->orderBy('reservation_date', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    // Book is reserved for another member
    if ($readyReservation && $readyReservation->user_id != $userId) {
        return redirect()->back()->with('error', 'This book is reserved for another member.');
    }

    // Book is reserved but no ready reservation exists yet
    if ($book->status == 'reserved' && !$readyReservation) {
        return redirect()->back()->with('error', 'This book is reserved for the reservation queue.');
    }

    // No copies available
    if (!$readyReservation && $book->available_copies <= 0) {
        return redirect()->back()->with('error', 'This book is not available.');
    }

    // Prevent duplicate borrow requests
    $existingBorrow = DB::table('borrows')
        ->where('user_id', $userId)
        ->where('book_id', $book_id)
        ->whereIn('status', [
            'pending_borrow',
            'borrowed',
            'return_requested'
        ])
        ->first();

    if ($existingBorrow) {
        return redirect()->back()->with('error', 'You already have a borrow request or borrowed copy for this book.');
    }

    // Create borrow request
    DB::table('borrows')->insert([
        'user_id' => $userId,
        'book_id' => $book_id,
        'borrow_date' => now()->toDateString(),
        'due_date' => null,
        'return_date' => null,
        'status' => 'pending_borrow',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    // If this user is the one whose reservation is ready,
    // remove the reservation because it is now being borrowed.
    if ($readyReservation && $readyReservation->user_id == $userId) {
        DB::table('reservations')
            ->where('id', $readyReservation->id)
            ->delete();
    }

    return redirect()->back()->with('success', 'Borrow request submitted.');
}
public function reserveBook($book_id)
{
    $blocked = $this->accountBlockedResponse();

    if ($blocked) {
        return $blocked;
    }

    $userId = session('user_id');

    $book = DB::table('books')->where('id', $book_id)->first();

    if (!$book) {
        return redirect()->back()->with('error', 'Book not found.');
    }

    // Only allow reservation if the book has no available copies
    // OR if the book is already reserved for a queue.
    if ($book->available_copies > 0 && $book->status != 'reserved') {
        return redirect()->back()->with('error', 'This book is still available. Please use Borrow Request instead.');
    }

    $existingBorrow = DB::table('borrows')
        ->where('user_id', $userId)
        ->where('book_id', $book_id)
        ->whereIn('status', ['pending_borrow', 'borrowed', 'return_requested'])
        ->first();

    if ($existingBorrow) {
        return redirect()->back()->with('error', 'You already have a borrow request or borrowed copy for this book.');
    }

    $existingReservation = DB::table('reservations')
        ->where('user_id', $userId)
        ->where('book_id', $book_id)
        ->whereIn('status', ['pending', 'ready_to_borrow'])
        ->first();

    if ($existingReservation) {
        return redirect()->back()->with('error', 'You already have a reservation for this book.');
    }

    DB::table('reservations')->insert([
        'user_id' => $userId,
        'book_id' => $book_id,
        'reservation_date' => now()->toDateString(),
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->back()->with('success', 'Reservation submitted.');
}
    public function returnRequest($borrow_id)
    {
        $userId = session('user_id');

        $borrow = DB::table('borrows')
            ->where('id', $borrow_id)
            ->where('user_id', $userId)
            ->where('status', 'borrowed')
            ->first();

        if (!$borrow) {
            return redirect()->back()->with('error', 'Borrow record not found.');
        }

        DB::table('borrows')->where('id', $borrow_id)->update([
            'status' => 'return_requested',
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Return request submitted.');
    }

    public function borrowed()
    {
        $userId = session('user_id');

        $borrows = DB::table('borrows')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select('borrows.*', 'books.title')
            ->where('borrows.user_id', $userId)
            ->get();

        return view('user.my_borrowed', compact('borrows'));
    }

    public function reservations()
    {
        $userId = session('user_id');

        $reservations = DB::table('reservations')
            ->join('books', 'reservations.book_id', '=', 'books.id')
            ->select('reservations.*', 'books.title')
            ->where('reservations.user_id', $userId)
            ->get();

        return view('user.my_reservations', compact('reservations'));
    }

    public function penalties()
    {
        $userId = session('user_id');

        $penalties = DB::table('penalties')
            ->join('borrows', 'penalties.borrow_id', '=', 'borrows.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select('penalties.*', 'books.title')
            ->where('penalties.user_id', $userId)
            ->orderBy('penalties.created_at', 'desc')
            ->get();

        $totalPenalty = DB::table('penalties')
            ->where('user_id', $userId)
            ->where('status', 'unpaid')
            ->sum('amount');

        return view('user.my_penalties', compact('penalties', 'totalPenalty'));
    }

    private function advanceReservationQueue($bookId)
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

public function cancelReservation($id)
{
    $userId = session('user_id');

    $reservation = DB::table('reservations')
        ->where('id', $id)
        ->where('user_id', $userId)
        ->first();

    if (!$reservation) {
        return redirect()->back()->with('error', 'Reservation not found.');
    }

    $bookId = $reservation->book_id;
    $wasReady = $reservation->status == 'ready_to_borrow';

    DB::table('reservations')->where('id', $id)->delete();

    if ($wasReady) {
        $this->advanceReservationQueue($bookId);
    }

    return redirect()->back()->with('success', 'Reservation cancelled.');
}
public function profile()
{
    $user = $this->getCurrentUser();

    if (!$user) {
        return redirect()->route('login')
            ->with('error', 'Please login first.');
    }

    return view('user.profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|max:100',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|max:30',
        'age' => 'nullable|integer|min:1|max:120'
    ]);

    $userId = session('user_id');

    DB::table('users')
        ->where('id', $userId)
        ->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'age' => $request->age,
            'updated_at' => now()
        ]);

    session([
        'user_name' => $request->name
    ]);

    return redirect()
        ->route('user.profile')
        ->with('success', 'Profile updated successfully.');
}
}