<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // ── Date filter (defaults to today)
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        // ── 1. Daily Borrowed (FR13)
        $dailyBorrowed = Borrow::with(['user', 'book'])
            ->whereDate('borrow_date', $date)
            ->get();

        // ── 2. Daily Returned (FR13)
        $dailyReturned = Borrow::with(['user', 'book'])
            ->whereDate('updated_at', $date)
            ->where('status', 'returned')
            ->get();

        // ── 3. Overdue Books (FR9 / UC-012)
        $overdueBooks = Borrow::with(['user', 'book'])
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', Carbon::today())
            ->get()
            ->map(function ($borrow) {
                $borrow->days_overdue = Carbon::today()
                    ->diffInDays($borrow->due_date);
                $borrow->fine = $borrow->days_overdue * 20; // NFR-1.6: 20 ETB/day
                return $borrow;
            });

        // ── 4. Most Borrowed Books (Objective 9)
        $mostBorrowed = Borrow::with('book')
            ->selectRaw('isbn, COUNT(*) as borrow_count')
            ->groupBy('isbn')
            ->orderByDesc('borrow_count')
            ->limit(10)
            ->get();

        // ── 5. Summary stat cards
        $stats = [
            'total_borrowed_today' => $dailyBorrowed->count(),
            'total_returned_today' => $dailyReturned->count(),
            'total_overdue'        => $overdueBooks->count(),
            'total_fines_etb'      => $overdueBooks->sum('fine'),
        ];

        return view('admin.reports.index', compact(
            'dailyBorrowed',
            'dailyReturned',
            'overdueBooks',
            'mostBorrowed',
            'stats',
            'date'
        ));
    }

    public function export(Request $request)
    {
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        $filename = 'ewuket_birhan_report_' . $date->toDateString() . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($date) {
            $handle = fopen('php://output', 'w');

            // ── Section 1: Daily Borrowed ─────────────────────────────────────
            fputcsv($handle, ['===== DAILY BORROWED — ' . $date->format('M d, Y') . ' =====']);
            fputcsv($handle, ['Member ID', 'Member Name', 'Book Title', 'ISBN', 'Borrow Date', 'Due Date']);

            $dailyBorrowed = Borrow::with(['user', 'book'])
                ->whereDate('borrow_date', $date)
                ->where('status', 'borrowed')
                ->get();

            foreach ($dailyBorrowed as $t) {
                fputcsv($handle, [
                    $t->user->member_id              ?? 'N/A',
                    $t->user->full_name              ?? 'N/A',
                    $t->book->title                  ?? 'N/A',
                    $t->isbn,
                    Carbon::parse($t->borrow_date)->format('M d, Y'),
                    Carbon::parse($t->due_date)->format('M d, Y'),
                ]);
            }

            // ── Blank row separator ───────────────────────────────────────────
            fputcsv($handle, []);

            // ── Section 2: Daily Returned ─────────────────────────────────────
            fputcsv($handle, ['===== DAILY RETURNED — ' . $date->format('M d, Y') . ' =====']);
            fputcsv($handle, ['Member ID', 'Member Name', 'Book Title', 'ISBN', 'Borrow Date']);

            $dailyReturned = Borrow::with(['user', 'book'])
                ->whereDate('updated_at', $date)
                ->where('status', 'returned')
                ->get();

            foreach ($dailyReturned as $t) {
                fputcsv($handle, [
                    $t->user->member_id              ?? 'N/A',
                    $t->user->full_name              ?? 'N/A',
                    $t->book->title                  ?? 'N/A',
                    $t->isbn,
                    Carbon::parse($t->borrow_date)->format('M d, Y'),
                ]);
            }

            fputcsv($handle, []);

            // ── Section 3: Overdue Books ──────────────────────────────────────
            fputcsv($handle, ['===== OVERDUE BOOKS =====']);
            fputcsv($handle, ['Member ID', 'Member Name', 'Book Title', 'ISBN', 'Due Date', 'Days Overdue', 'Fine (ETB)']);

            $overdueBooks = Borrow::with(['user', 'book'])
                ->where('status', 'borrowed')
                ->whereDate('due_date', '<', Carbon::today())
                ->get();

            foreach ($overdueBooks as $t) {
                $daysOverdue = Carbon::today()->diffInDays($t->due_date);
                $fine        = $daysOverdue * 20;
                fputcsv($handle, [
                    $t->user->member_id              ?? 'N/A',
                    $t->user->full_name              ?? 'N/A',
                    $t->book->title                  ?? 'N/A',
                    $t->isbn,
                    Carbon::parse($t->due_date)->format('M d, Y'),
                    $daysOverdue . ' days',
                    $fine . ' ETB',
                ]);
            }

            fputcsv($handle, []);

            // ── Section 4: Most Borrowed Books ───────────────────────────────
            fputcsv($handle, ['===== MOST BORROWED BOOKS (TOP 10) =====']);
            fputcsv($handle, ['Rank', 'Book Title', 'Author', 'ISBN', 'Times Borrowed']);

            $mostBorrowed = Borrow::with('book')
                ->selectRaw('isbn, COUNT(*) as borrow_count')
                ->groupBy('isbn')
                ->orderByDesc('borrow_count')
                ->limit(10)
                ->get();

            foreach ($mostBorrowed as $index => $t) {
                fputcsv($handle, [
                    '#' . ($index + 1),
                    $t->book->title  ?? 'N/A',
                    $t->book->author ?? 'N/A',
                    $t->isbn,
                    $t->borrow_count,
                ]);
            }

            fputcsv($handle, []);

            // ── Section 5: Summary ────────────────────────────────────────────
            fputcsv($handle, ['===== SUMMARY =====']);
            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Borrowed Today',   $dailyBorrowed->count()]);
            fputcsv($handle, ['Returned Today',   $dailyReturned->count()]);
            fputcsv($handle, ['Total Overdue',    $overdueBooks->count()]);
            fputcsv($handle, ['Total Fines',      ($overdueBooks->count() > 0
                                ? $overdueBooks->sum(fn($t) => Carbon::today()->diffInDays($t->due_date) * 20)
                                : 0) . ' ETB']);
            fputcsv($handle, ['Report Date',      $date->format('M d, Y')]);
            fputcsv($handle, ['Generated At',     Carbon::now()->format('M d, Y h:i A')]);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}