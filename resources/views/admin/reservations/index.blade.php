<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Book Reservations</title>
    <!-- Tailwind CSS CDN for instant styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Dashboard Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="min-h-screen flex">
        
        <!-- ── SIDEBAR PANEL ──────────────────────────────────────────────── -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
            <!-- Library Brand Header -->
            <div class="h-16 flex items-center px-6 border-b border-gray-200">
                <span class="text-xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-book-open text-blue-600"></i> Library Admin
                </span>
            </div>

            <!-- Sidebar Navigation Links -->
            <nav class="flex-1 p-4 space-y-1">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-chart-line text-lg w-5 text-gray-400"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-users text-lg w-5 text-gray-400"></i>
                    <span>Library Members</span>
                </a>

                <!-- Reservations List Button (Highlighted as Active) -->
                <a href="{{ route('admin.reservations.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-blue-700 bg-blue-50/80 border border-blue-100 transition-colors">
                    <i class="fa-solid fa-list-check text-lg w-5 text-blue-600"></i>
                    <span>Reservations List</span>
                </a>

                <!-- Reports Button (Placed cleanly right below Reservations) -->
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-chart-pie text-lg w-5 text-gray-400"></i>
                    <span>Reports</span>
                </a>
            </nav>
        </aside>

        <!-- ── MAIN CONTAINER AREA ────────────────────────────────────────── -->
        <main class="flex-1 flex flex-col overflow-x-hidden">
            
            <!-- Top Dashboard Header Bar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 z-10">
                <div class="flex items-center gap-2 text-sm text-gray-500 font-medium">
                    <a href="{{ route('admin.admin_dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">      
                    <span>Admin</span>
                    </a>
                    <i class="fa-solid fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-gray-900 font-semibold">Reservations Queue</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm">
                        A
                    </div>
                </div>
            </header>

            <!-- Main Dynamic Page Content Content -->
            <div class="p-8 max-w-7xl w-full mx-auto flex-1">
                
                <!-- Section Title Banner -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Master Reservations Queue</h1>
                    <p class="text-sm text-gray-500 mt-1">Monitor all active waitlists and timed 24-hour collection rules across library inventory.</p>
                </div>

                <!-- 🔍 SEARCH FORM FUNCTIONALITY -->
                <div class="mb-6 bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                    <form action="{{ route('admin.reservations.index') }}" method="GET" class="flex gap-3">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   value="{{ $search }}"
                                   placeholder="Search by member full name..." 
                                   class="w-full pl-10 pr-4 py-2 text-sm bg-gray-50/50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-900">
                        </div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm shadow-blue-500/10">
                            Search
                        </button>
                        @if($search)
                            <a href="{{ route('admin.reservations.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center">
                                Clear
                            </a>
                        @endif
                    </form>
                </div>

                <!-- 📊 RESERVATIONS DATA TABLE -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 border-b border-gray-200 text-gray-500 text-xs uppercase font-semibold tracking-wider">
                                    <th class="px-6 py-4">Member Name</th>
                                    <th class="px-6 py-4">Book Title</th>
                                    <th class="px-6 py-4">ISBN</th>
                                    <th class="px-6 py-4 text-center">Queue Position</th>
                                    <th class="px-6 py-4">Current Status</th>
                                    <th class="px-6 py-4">Reserved At</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                                @forelse($reservations as $res)
                                    <tr class="hover:bg-gray-50/40 transition-colors">
                                        <!-- 1. Member name and sub-details -->
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-900 block">{{ $res->user->full_name ?? 'Unknown Member' }}</span>
                                            <span class="text-xs font-mono text-gray-400">ID: {{ $res->member_id }}</span>
                                        </td>
                                        
                                        <!-- 2. Book Title -->
                                        <td class="px-6 py-4 font-medium text-gray-900 max-w-xs truncate">
                                            {{ $res->book->title ?? 'Book Missing' }}
                                        </td>
                                        
                                        <!-- 3. ISBN Identifier -->
                                        <td class="px-6 py-4 font-mono text-xs text-gray-400">
                                            {{ $res->isbn }}
                                        </td>
                                        
                                        <!-- 4. Dynamic Queue layout calculations -->
                                        <td class="px-6 py-4 text-center">
                                            @if($res->status === 'ready')
                                                <span class="text-amber-700 font-bold text-xs bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-md">Front Desk Pick-up</span>
                                            @elseif($res->queue_position == 0 || $res->status !== 'pending')
                                                <span class="text-gray-300 font-medium">—</span>
                                            @else
                                                <span class="font-bold text-blue-600 bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-full text-xs">#{{ $res->queue_position }}</span>
                                            @endif
                                        </td>
                                        
                                        <!-- 5. Status styling badges matching database updates -->
                                        <td class="px-6 py-4">
                                            @if($res->status === 'pending')
                                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-blue-50 text-blue-700 border border-blue-100">Waiting Line</span>
                                            @elseif($res->status === 'ready')
                                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-amber-50 text-amber-700 border border-amber-100 animate-pulse">Awaiting Pickup (24h)</span>
                                            @elseif($res->status === 'fulfilled')
                                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100">Fulfilled</span>
                                            @elseif($res->status === 'expired')
                                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-red-50 text-red-600 border border-red-100">Hold Expired</span>
                                            @else
                                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-gray-50 text-gray-500 border border-gray-200">Cancelled</span>
                                            @endif
                                        </td>
                                        
                                        <!-- 6. Created timestamp tracking -->
                                        <td class="px-6 py-4 text-xs text-gray-400 font-medium">
                                            {{ $res->created_at ? $res->created_at->format('M d, Y h:i A') : 'N/A' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 font-medium">
                                            <i class="fa-regular fa-folder-open text-4xl mb-3 block text-gray-300"></i>
                                            No active book reservations matched your search query parameters.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- 📄 Dynamic Laravel Pagination Controls Footer -->
                    @if($reservations->hasPages())
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                            {{ $reservations->appends(['search' => $search])->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>

</body>
</html>