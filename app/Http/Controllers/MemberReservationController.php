<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // ✨ Added this import for date math calculations

class MemberReservationController extends Controller
{
    // ── Show search page ──────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $memberId = Auth::user()->member_id;

        // ── 0. Fail-Safe: Auto-expire ready holds if user loads page after 24 hrs ──
        $overduePickups = Reservation::where('member_id', $memberId)
            ->where('status', 'ready')
            ->where('notified_at', '<=', Carbon::now()->subHours(24))
            //->where('notified_at', '<=', Carbon::now()->subMinutes(1))
            ->get();

        foreach ($overduePickups as $expired) {
            $expired->update(['status' => 'expired']);

            // Push the rest of the waiting line forward for this book
            $remaining = Reservation::where('isbn', $expired->isbn)
                ->where('status', 'pending')
                ->orderBy('queue_position', 'asc')
                ->get();

            foreach ($remaining as $index => $res) {
                $res->update(['queue_position' => $index + 1]);
            }

            // Hand the book to the next person now at position #1
            $nextInline = $remaining->first();
            if ($nextInline) {
                $nextInline->update([
                    'status' => 'ready',
                    'notified_at' => Carbon::now(),
                    'queue_position' => 0
                ]);
            }
        }

        // ── Existing book search ──────────────────────────────────────────────
        $query  = $request->input('search');
        $books  = collect();

        if ($query) {
            $books = Book::where('title', 'LIKE', "%{$query}%")
                ->orWhere('author', 'LIKE', "%{$query}%")
                ->orWhere('isbn', 'LIKE', "%{$query}%")
                ->orWhere('category', 'LIKE', "%{$query}%")
                ->get()
                ->map(function ($book) {
                    // Calculate available copies: total minus active borrows
                    $borrowedCount = Borrow::where('isbn', $book->isbn)
                        ->where('status', 'borrowed')
                        ->count();

                    $book->available_copies = max(0, $book->number_of_copies - $borrowedCount);

                    // Count how many people are already waiting in line
                    $book->queue_count = Reservation::where('isbn', $book->isbn)
                        ->where('status', 'pending')
                        ->count();

                    // FIX: Include both pending and ready statuses so they can't duplicate a ready book
                    $book->already_reserved = Reservation::where('isbn', $book->isbn)
                        ->where('member_id', Auth::user()->member_id)
                        ->whereIn('status', ['pending', 'ready'])
                        ->exists();

                    return $book;
                });
        }

        // Member's current active reservations (FIX: Fetch 'ready' items too!)
        $myReservations = Reservation::with('book')
            ->where('member_id', $memberId)
            ->whereIn('status', ['pending', 'ready'])
            ->orderBy('reserved_at', 'desc')
            ->get();

        // NFR-1.3: max 1 active reservation at a time
        $hasActiveReservation = $myReservations->count() >= 1;

        return view('member.reservations.index', compact(
            'books',
            'query',
            'myReservations',
            'hasActiveReservation'
        ));
    }

    // ── Store a new reservation ───────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|exists:books,isbn',
        ]);

        $member = Auth::user();
        $isbn   = $request->isbn;

        // NFR-1.3: Block if member already has 1 active reservation (pending or ready)
        $activeReservations = Reservation::where('member_id', $member->member_id)
            ->whereIn('status', ['pending', 'ready'])
            ->count();

        if ($activeReservations >= 1) {
            return redirect()
                ->route('member.reservations.index')
                ->with('error', 'You already have an active reservation. You may only reserve 1 book at a time.');
        }

        // Block if member already reserved this exact book
        $alreadyReserved = Reservation::where('member_id', $member->member_id)
            ->where('isbn', $isbn)
            ->whereIn('status', ['pending', 'ready'])
            ->exists();

        if ($alreadyReserved) {
            return redirect()
                ->route('member.reservations.index')
                ->with('error', 'You have already reserved this book.');
        }

        // Block if book actually has copies available — they should borrow, not reserve
        $borrowedCount    = Borrow::where('isbn', $isbn)->where('status', 'borrowed')->count();
        $book             = Book::where('isbn', $isbn)->firstOrFail();
        $availableCopies  = max(0, $book->number_of_copies - $borrowedCount);

        if ($availableCopies > 0) {
            return redirect()
                ->route('member.reservations.index')
                ->with('error', 'This book is currently available. Please borrow it directly instead of reserving it.');
        }

        // Calculate queue position
        $queuePosition = Reservation::where('isbn', $isbn)
            ->where('status', 'pending')
            ->count() + 1;

        Reservation::create([
            'member_id'      => $member->member_id,
            'isbn'           => $isbn,
            'queue_position' => $queuePosition,
            'status'         => 'pending',
        ]);

        return redirect()
            ->route('member.reservations.index')
            ->with('success', "You are number {$queuePosition} in the queue for \"{$book->title}\". We will notify you when it becomes available.");
    }

    // ── Cancel a reservation ──────────────────────────────────────────────────
    public function cancel($id)
    {
        // Safety guard: Members can only cancel active reservations
        $reservation = Reservation::where('id', $id)
            ->where('member_id', Auth::user()->member_id)
            ->whereIn('status', ['pending', 'ready'])
            ->firstOrFail();

        $wasReady = $reservation->status === 'ready';
        $reservation->update(['status' => 'cancelled']);

        // Re-number the queue for this book after cancellation
        $remaining = Reservation::where('isbn', $reservation->isbn)
            ->where('status', 'pending')
            ->orderBy('queue_position', 'asc')
            ->get();

        foreach ($remaining as $index => $r) {
            $r->update(['queue_position' => $index + 1]);
        }

        // ✨ Edge Case Fix: If they cancelled a book that was ready for them,
        // instantly pass it to the next person waiting inline.
        if ($wasReady) {
            $nextInline = $remaining->first();
            if ($nextInline) {
                $nextInline->update([
                    'status' => 'ready',
                    'notified_at' => Carbon::now(),
                    'queue_position' => 0
                ]);
            }
        }

        return redirect()
            ->route('member.reservations.index')
            ->with('success', 'Your reservation has been cancelled successfully.');
    }
}