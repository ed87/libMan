<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Book;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReturnBookController extends Controller
{
    public function index(Request $request)
    {
        $loan = null;
        $daysOverdue = 0;
        $fineAmount = 0;

        // Execute search if inputs are provided
        if ($request->has('member_name') && $request->has('book_name')) {
            $loan = Borrow::where('status', 'active')
                ->whereHas('user', function ($query) use ($request) {
                    $query->where('full_name', 'LIKE', '%' . $request->member_name . '%');
                })
                ->whereHas('book', function ($query) use ($request) {
                    $query->where('title', 'LIKE', '%' . $request->book_name . '%');
                })
                ->first();

            if (!$loan) {
                return redirect()->back()->withInput()->withErrors(['error' => 'No active loan record found matching those names.']);
            }

            // Calculate Fines (BR-5.1 & BR-5.3 Grace Period)
            $dueDate = Carbon::parse($loan->due_date);
            $today = Carbon::now();

            if ($today->gt($dueDate)) {
                $daysOverdue = (int) $today->diffInDays($dueDate);
                
                // BR-5.3: Grace period (First day late is free)
                if ($daysOverdue <= 1) {
                    $fineAmount = 0;
                } else {
                    // BR-5.1: 20 Birr per day
                    $fineAmount = $daysOverdue * 20; 
                }

                // BR-5.2: Maximum fine limit capping (Fallback to 1000 Birr if price isn't set)
                $maxFine = $loan->book->price ?? 1000;
                if ($fineAmount > $maxFine) {
                    $fineAmount = $maxFine;
                }
            }
        }

        return view('admin.borrows.return', compact('loan', 'daysOverdue', 'fineAmount'));
    }

    public function process(Request $request, $id)
    {
        $loan = Borrow::findOrFail($id);
        
        try {
            // Keep track of whether a reservation got triggered to optimize redirect messaging
            $reservationTriggered = false;

            DB::transaction(function () use ($loan, $request, &$reservationTriggered) {
                $book = Book::where('isbn', $loan->isbn)->first();

                // Handle damage penalty evaluation
                $damageFee = $request->has('is_damaged') ? 150.00 : 0.00; 

                // Update Loan Registry Line Row Item State
                $loan->update([
                    'status' => 'returned',
                    'returned_at' => Carbon::now(),
                    'fine_amount' => $request->input('fine_amount', 0),
                    'damage_fee' => $damageFee,
                    'is_damaged' => $request->has('is_damaged')
                ]);

                // Increment copy counter inventory metrics back into the main library stock
                if ($book) {
                    $book->increment('number_of_copies');
                }

                // ── BR-3.2: Reservation Queue Activation Trigger ─────────────────────
                // Find the absolute first person waiting in line for this exact book
                $nextInQueue = Reservation::where('isbn', $loan->isbn)
                    ->where('status', 'pending')
                    ->orderBy('queue_position', 'asc')
                    ->first();

                if ($nextInQueue) {
                    $nextInQueue->update([
                        'status' => 'ready',
                        'notified_at' => Carbon::now(), // Start the 24-hour countdown clock!
                        'queue_position' => 0           // Remove from the active line positions
                    ]);
                    $reservationTriggered = true;
                }
            });

            // Return clean dynamic success message back to layout screen
            if ($reservationTriggered) {
                return redirect()->route('admin.returns.index')
                    ->with('success', 'Book returned successfully! The book is now held, and the next member in the queue has been given 24 hours to collect it.');
            }

            return redirect()->route('admin.returns.index')
                ->with('success', 'Book returned successfully and inventory updated.');

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Transaction failed. Please try again or contact administration.']);
        }
    }
}