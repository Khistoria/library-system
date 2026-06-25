<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        if (session('role') != 'admin') {
            return redirect()->route('login')->with('error', 'Admin access only.');
        }

        $query = DB::table('books')
            ->leftJoin('categories', 'books.category_id', '=', 'categories.id')
            ->select('books.*', 'categories.category_name');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('books.title', 'like', '%' . $request->search . '%')
                  ->orWhere('books.author', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category_id) {
            $query->where('books.category_id', $request->category_id);
        }

        $books = $query->get();
        $categories = DB::table('categories')->get();

        $uniqueBooks = DB::table('books')->count();
        $existingCopies = DB::table('books')->sum('total_copies');
        $existingCategories = DB::table('categories')->count();

        return view('admin.books', compact(
            'books',
            'categories',
            'uniqueBooks',
            'existingCopies',
            'existingCategories'
        ));
    }

    public function store(Request $request)
{
    DB::table('books')->insert([
        'title' => $request->title,
        'author' => $request->author,
        'category_id' => $request->category_id,
        'total_copies' => $request->total_copies,
        'available_copies' => $request->total_copies,
        'status' => $request->total_copies > 0
            ? 'available'
            : 'unavailable',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    DB::table('activity_logs')->insert([
        'activity' => 'Admin added book "' . $request->title . '"',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('admin.books');
}
public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'category_id' => 'required',
        'total_copies' => 'required|integer|min:0',
        'available_copies' => 'required|integer|min:0'
    ]);

    $book = DB::table('books')->where('id', $id)->first();

    if (!$book) {
        return redirect()->route('admin.books')
            ->with('error', 'Book not found.');
    }

    if ($request->available_copies > $request->total_copies) {
        return redirect()->back()
            ->with('error', 'Available copies cannot be greater than total copies.');
    }

    $borrowedCopies = DB::table('borrows')
        ->where('book_id', $id)
        ->whereIn('status', ['borrowed', 'return_requested'])
        ->count();

    if ($request->total_copies < $borrowedCopies) {
        return redirect()->back()
            ->with('error', 'Total copies cannot be lower than currently borrowed copies.');
    }

    $maxAvailable = $request->total_copies - $borrowedCopies;

    if ($request->available_copies > $maxAvailable) {
        return redirect()->back()
            ->with('error', 'Available copies is too high. Some copies are currently borrowed.');
    }

    DB::table('books')
        ->where('id', $id)
        ->update([
            'title' => $request->title,
            'author' => $request->author,
            'category_id' => $request->category_id,
            'total_copies' => $request->total_copies,
            'available_copies' => $request->available_copies,
            'status' => $request->available_copies > 0 ? 'available' : 'unavailable',
            'updated_at' => now()
        ]);

    DB::table('activity_logs')->insert([
        'activity' => 'Admin updated book "' . $book->title . '"',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('admin.books')
        ->with('success', 'Book updated successfully.');
}

    public function delete($id)
{
    $book = DB::table('books')
        ->where('id', $id)
        ->first();

    DB::table('books')
        ->where('id', $id)
        ->delete();

    DB::table('activity_logs')->insert([
        'activity' => 'Admin deleted book "' . $book->title . '"',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('admin.books');
}

   public function storeCategory(Request $request)
{
    DB::table('categories')->insert([
        'category_name' => $request->category_name,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    DB::table('activity_logs')->insert([
        'activity' => 'Admin added category "' . $request->category_name . '"',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('admin.books');
}
}