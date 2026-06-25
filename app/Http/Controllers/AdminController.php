<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (session('role') != 'admin') {
            return redirect()->route('login')
                ->with('error', 'Admin access only.');
        }

        $borrowedBooks = DB::table('borrows')
            ->where('status', 'borrowed')
            ->count();

        $activeMembers = DB::table('users')
            ->where('role', 'user')
            ->count();

        $pendingBorrowRequests = DB::table('borrows')
            ->whereIn('status', ['pending_borrow', 'return_requested'])
            ->count();

        $pendingReservationRequests = DB::table('reservations')
            ->whereIn('status', ['pending', 'ready_to_borrow'])
            ->count();

        $pendingRequests = $pendingBorrowRequests + $pendingReservationRequests;

        $overdueBooks = DB::table('borrows')
            ->where('due_date', '<', now())
            ->whereNull('return_date')
            ->count();

        $activityLogs = DB::table('activity_logs')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $borrowReturnLogs = DB::table('borrows')
            ->join('users', 'borrows.user_id', '=', 'users.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select(
                'users.name as member_name',
                'books.title as book_title',
                'borrows.status',
                'borrows.updated_at as request_date',
                DB::raw("
                    CASE
                        WHEN borrows.status = 'pending_borrow' THEN 'Borrow Request'
                        WHEN borrows.status = 'return_requested' THEN 'Return Request'
                        ELSE 'Borrow / Return Request'
                    END as request_type
                ")
            )
            ->whereIn('borrows.status', ['pending_borrow', 'return_requested']);

        $reservationLogs = DB::table('reservations')
            ->join('users', 'reservations.user_id', '=', 'users.id')
            ->join('books', 'reservations.book_id', '=', 'books.id')
            ->select(
                'users.name as member_name',
                'books.title as book_title',
                'reservations.status',
                'reservations.created_at as request_date',
                DB::raw("'Reservation Request' as request_type")
            )
            ->whereIn('reservations.status', ['pending', 'ready_to_borrow']);

        $requestLogs = $borrowReturnLogs
            ->unionAll($reservationLogs)
            ->orderBy('request_date', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'borrowedBooks',
            'activeMembers',
            'pendingRequests',
            'overdueBooks',
            'activityLogs',
            'requestLogs'
        ));
    }

    public function profile()
    {
        if (session('role') != 'admin') {
            return redirect()->route('login')
                ->with('error', 'Admin access only.');
        }

        $admin = DB::table('users')
            ->where('id', session('user_id'))
            ->first();

        return view('admin.profile', compact('admin'));
    }
}