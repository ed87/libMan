<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowController extends Controller
{
    public function create()
    {
        return view('admin.borrows.create');
    }

    public function store(Request $request)
    {
        // 1. Core Format Validation
        $request->validate([
            'member_id' => 'required|string',
            'isbn'      => 'required|string|digits:13',
        ]);

        // Exception Flow 2a: Validate Member Existence
        $member = User::where('member_id', $request->member_id)->first();
        if (!$member) {
            return redirect()->back()->withInput()->withErrors(['member_id' => 'Member not found. Please verify the Member ID and try again.']);
        }

        // Alternative Flow 1b / BR-1.1: Max Borrowing Limit check
        $activeBorrowsCount = Borrow::where('member_id', $member->member_id)
            ->where('status', 'active')
            ->count();

        if ($activeBorrowsCount >= 2) {
            return redirect()->back()->withInput()->withErrors(['member_id' => 'Borrowing limit reached. Member must return a book before borrowing another.']);
        }

        // Exception Flow 2b: Validate Book Existence
        $book = Book::where('isbn', $request->isbn)->first();
        if (!$book) {
            return redirect()->back()->withInput()->withErrors(['isbn' => 'Book not found. Please verify the ISBN and try again.']);
        }

        // Alternative Flow 1a / BR-1.4: Check Copy Availability Inventory
        if ($book->number_of_copies < 1) {
            return redirect()->back()->withInput()->withErrors(['isbn' => 'No copies are available. All copies of the requested book are currently borrowed.']);
        }

        // Exception Flow 2c: Secure database transaction execution block
        try {
            DB::transaction(function () use ($member, $book) {
                // BR-1.2: Automatically calculate timeline deadline logic values
                $borrowDate = Carbon::now();
                $dueDate = $borrowDate->copy()->addDays(7);

                // Create the transaction row registry
                Borrow::create([
                    'member_id'   => $member->member_id,
                    'isbn'        => $book->isbn,
                    'borrow_date' => $borrowDate,
                    'due_date'    => $dueDate,
                    'status'      => 'active'
                ]);

                // Automatically decrement the available copy count for that book entry in real time
                $book->decrement('number_of_copies');
            });

            $dueDateFormatted = Carbon::now()->addDays(7)->format('M d, Y');
            return redirect()
                ->route('admin.borrows.create')
                ->with('success', "Book Borrowed Successfully! Due date set to: {$dueDateFormatted}. Summary profile updated.");

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Transaction failed. Please try again or contact the system administrator.']);
        }
    }
}