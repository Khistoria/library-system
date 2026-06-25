<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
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

    public function index(Request $request)
    {
        $filter = $request->filter ?? 'all';

        $query = DB::table('penalties')
            ->join('users', 'penalties.user_id', '=', 'users.id')
            ->join('borrows', 'penalties.borrow_id', '=', 'borrows.id')
            ->join('books', 'borrows.book_id', '=', 'books.id')
            ->select(
                'penalties.*',
                'users.name as member_name',
                'users.account_status',
                'books.title as book_title'
            )
            ->orderBy('penalties.created_at', 'desc');

        if ($filter == 'unpaid') {
            $query->where('penalties.status', 'unpaid');
        }

        if ($filter == 'paid') {
            $query->where('penalties.status', 'paid');
        }

        $penalties = $query->get();

        return view('admin.reports', compact('penalties', 'filter'));
    }

    public function markPaid($id)
    {
        $penalty = DB::table('penalties')->where('id', $id)->first();

        if (!$penalty) {
            return redirect()->back()->with('error', 'Penalty not found.');
        }

        DB::table('penalties')
            ->where('id', $id)
            ->update([
                'status' => 'paid',
                'updated_at' => now()
            ]);

        $this->updateUserPenaltyStatus($penalty->user_id);

        DB::table('activity_logs')->insert([
            'activity' => 'Penalty #' . $id . ' was marked as paid.',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Penalty marked as paid. User status updated.');
    }
}