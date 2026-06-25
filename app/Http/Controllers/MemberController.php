<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect()->route('login')->with('error', 'Admin access only.');
        }

        $borrowCounts = DB::table('borrows')
            ->select('user_id', DB::raw('COUNT(*) as books_borrowed'))
            ->where('status', 'borrowed')
            ->groupBy('user_id');

        $penaltyCounts = DB::table('penalties')
            ->select('user_id', DB::raw('COUNT(*) as unpaid_penalties'))
            ->where('status', 'unpaid')
            ->groupBy('user_id');

        $query = DB::table('users')
            ->leftJoinSub($borrowCounts, 'borrow_counts', function ($join) {
                $join->on('users.id', '=', 'borrow_counts.user_id');
            })
            ->leftJoinSub($penaltyCounts, 'penalty_counts', function ($join) {
                $join->on('users.id', '=', 'penalty_counts.user_id');
            })
            ->select(
                'users.*',
                DB::raw('COALESCE(borrow_counts.books_borrowed, 0) as books_borrowed'),
                DB::raw('COALESCE(penalty_counts.unpaid_penalties, 0) as unpaid_penalties')
            )
            ->where('users.role', 'user');

        if ($request->status == 'Deactivated') {
            $query->where('users.account_status', 'Deactivated');
        } else {
            $query->where('users.account_status', '!=', 'Deactivated');
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('users.name', 'like', '%' . $request->search . '%')
                    ->orWhere('users.email', 'like', '%' . $request->search . '%')
                    ->orWhere('users.id', 'like', '%' . $request->search . '%');
            });
        }

        $members = $query
            ->orderBy('users.id', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.members', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email',
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'role' => 'user',
            'account_status' => 'Active',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()
            ->route('admin.members')
            ->with('success', 'Member registered successfully. Default password: password123');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'account_status' => 'required'
        ]);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'email' => $request->email,
                'account_status' => $request->account_status,
                'updated_at' => now()
            ]);

        return redirect()->route('admin.members')->with('success', 'Member updated successfully.');
    }

    public function deactivate($id)
    {
        DB::table('users')
            ->where('id', $id)
            ->update([
                'account_status' => 'Deactivated',
                'updated_at' => now()
            ]);

        return redirect()->route('admin.members')->with('success', 'Member deactivated successfully.');
    }

    public function reactivate($id)
    {
        DB::table('users')
            ->where('id', $id)
            ->update([
                'account_status' => 'Active',
                'updated_at' => now()
            ]);

        return redirect()->route('admin.members')->with('success', 'Member reactivated successfully.');
    }

    public function delete($id)
    {
        DB::table('users')->where('id', $id)->delete();

        return redirect()->route('admin.members')->with('success', 'Member deleted successfully.');
    }
}