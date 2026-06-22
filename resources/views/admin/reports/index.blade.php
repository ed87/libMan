<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports — Ewuket Birhan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ── Page Header ─────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Reports</h1>
            <p class="text-sm text-gray-500 mt-0.5">Library circulation analytics and activity logs</p>
        </div>
        <div class="flex items-center gap-3">

        {{-- Dashboard button --}}
        <a href="{{ route('admin.admin_dashboard') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-lg text-sm transition-colors flex items-center space-x-2">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        {{-- Download CSV button — passes the currently selected date along --}}
        <a href="{{ route('admin.reports.export', ['date' => $date->toDateString()]) }}"
           class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition-colors shadow-sm flex items-center space-x-2">
            <i class="fa-solid fa-file-csv"></i>
            <span>Download CSV</span>
        </a>
        </div>
        
    </div>

    {{-- ── Summary Stat Cards ───────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="bg-blue-100 text-blue-600 rounded-lg p-3">
                <i class="fa-solid fa-arrow-up-from-bracket text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Borrowed Today</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_borrowed_today'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="bg-green-100 text-green-600 rounded-lg p-3">
                <i class="fa-solid fa-rotate-left text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Returned Today</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_returned_today'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="bg-red-100 text-red-600 rounded-lg p-3">
                <i class="fa-solid fa-clock text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Overdue Books</p>
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_overdue'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center space-x-4">
            <div class="bg-orange-100 text-orange-600 rounded-lg p-3">
                <i class="fa-solid fa-coins text-lg"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Total Fines</p>
                <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_fines_etb']) }} ETB</p>
            </div>
        </div>

    </div>

    {{-- ── Section 1: Daily Circulation ────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- Header with date filter --}}
        <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-day text-blue-600"></i>
                    Daily Circulation Report
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">Borrowed and returned books for a selected day</p>
            </div>
            <form method="GET" action="{{ route('admin.reports') }}" class="flex items-center gap-2">
                <input type="date"
                       name="date"
                       value="{{ $date->toDateString() }}"
                       class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    Filter
                </button>
            </form>
        </div>

        {{-- Borrowed today --}}
        <div class="p-5 border-b border-gray-50">
            <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span>
                Borrowed on {{ $date->format('M d, Y') }}
                <span class="ml-1 text-xs font-medium bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">
                    {{ $dailyBorrowed->count() }}
                </span>
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b border-gray-100">
                            <th class="pb-2 pr-4 font-semibold">Member ID</th>
                            <th class="pb-2 pr-4 font-semibold">Member Name</th>
                            <th class="pb-2 pr-4 font-semibold">Book Title</th>
                            <th class="pb-2 pr-4 font-semibold">ISBN</th>
                            <th class="pb-2 pr-4 font-semibold">Borrow Date</th>
                            <th class="pb-2 font-semibold">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($dailyBorrowed as $t)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 pr-4 font-mono text-gray-600">{{ $t->user->member_id ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 font-medium text-gray-800">{{ $t->user->full_name ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 text-gray-700">{{ $t->book->title ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 font-mono text-gray-500 text-xs">{{ $t->book->isbn ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 text-gray-500">{{ \Carbon\Carbon::parse($t->borrow_date)->format('M d, Y') }}</td>
                            <td class="py-3 text-gray-500">{{ \Carbon\Carbon::parse($t->due_date)->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-400 text-sm">
                                No books borrowed on this date.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Returned today --}}
        <div class="p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>
                Returned on {{ $date->format('M d, Y') }}
                <span class="ml-1 text-xs font-medium bg-green-50 text-green-600 px-2 py-0.5 rounded-full">
                    {{ $dailyReturned->count() }}
                </span>
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b border-gray-100">
                            <th class="pb-2 pr-4 font-semibold">Member ID</th>
                            <th class="pb-2 pr-4 font-semibold">Member Name</th>
                            <th class="pb-2 pr-4 font-semibold">Book Title</th>
                            <th class="pb-2 pr-4 font-semibold">ISBN</th>
                            <th class="pb-2 font-semibold">Return Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($dailyReturned as $t)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 pr-4 font-mono text-gray-600">{{ $t->user->member_id ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 font-medium text-gray-800">{{ $t->user->full_name ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 text-gray-700">{{ $t->book->title ?? 'N/A' }}</td>
                            <td class="py-3 pr-4 font-mono text-gray-500 text-xs">{{ $t->book->isbn ?? 'N/A' }}</td>
                            <td class="py-3 text-gray-500">{{ \Carbon\Carbon::parse($t->updated_at)->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-400 text-sm">
                                No books returned on this date.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ── Section 2: Overdue Books ─────────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-red-500"></i>
                Overdue Books
            </h2>
            <p class="text-xs text-gray-400 mt-0.5">Books not returned by their due date · Fine: 20 ETB per day</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase border-b border-gray-100 bg-gray-50/70">
                        <th class="px-5 py-3 font-semibold">Member ID</th>
                        <th class="px-5 py-3 font-semibold">Member Name</th>
                        <th class="px-5 py-3 font-semibold">Book Title</th>
                        <th class="px-5 py-3 font-semibold">Due Date</th>
                        <th class="px-5 py-3 font-semibold">Days Overdue</th>
                        <th class="px-5 py-3 font-semibold">Fine (ETB)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($overdueBooks as $t)
                    <tr class="hover:bg-red-50/30">
                        <td class="px-5 py-3 font-mono text-gray-600">{{ $t->user->member_id ?? 'N/A' }}</td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $t->user->full_name ?? 'N/A' }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $t->book->title ?? 'N/A' }}</td>
                        <td class="px-5 py-3 text-red-500 font-medium">{{ \Carbon\Carbon::parse($t->due_date)->format('M d, Y') }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                {{ $t->days_overdue }} days
                            </span>
                        </td>
                        <td class="px-5 py-3 font-bold text-red-600">{{ number_format($t->fine) }} ETB</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-400 text-sm">
                            No overdue books at the moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Section 3: Most Borrowed Books ──────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-fire text-orange-500"></i>
                Most Borrowed Books
            </h2>
            <p class="text-xs text-gray-400 mt-0.5">Top 10 most requested titles in the library</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase border-b border-gray-100 bg-gray-50/70">
                        <th class="px-5 py-3 font-semibold">Rank</th>
                        <th class="px-5 py-3 font-semibold">Book Title</th>
                        <th class="px-5 py-3 font-semibold">Author</th>
                        <th class="px-5 py-3 font-semibold">ISBN</th>
                        <th class="px-5 py-3 font-semibold">Times Borrowed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($mostBorrowed as $index => $t)
                    <tr class="hover:bg-gray-50/50">
                        <td class="px-5 py-3">
                            <span class="font-bold text-gray-400">#{{ $index + 1 }}</span>
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $t->book->title ?? 'N/A' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $t->book->author ?? 'N/A' }}</td>
                        <td class="px-5 py-3 font-mono text-gray-500 text-xs">{{ $t->book->isbn ?? 'N/A' }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-100">
                                {{ $t->borrow_count }} times
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400 text-sm">
                            No borrowing data available yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>