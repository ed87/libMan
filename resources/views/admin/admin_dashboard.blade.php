<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ewket Birhan Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center justify-center border-b border-gray-100">
            <span class="text-xl font-bold text-blue-700 tracking-wide">
                <i class="fa-solid fa-book-open mr-2"></i>Ewket Birhan
            </span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="#" class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-house w-6"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('books.search') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-magnifying-glass w-6"></i>
                <span>Search Book</span>
            </a>

            <a href="{{ route('admin.borrows.create') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-chart-pie w-6 text-lg"></i>
                <span>Borrow Book</span>
            </a>

            <a href="{{ route('admin.returns.index') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-rotate-left w-6"></i>
                <span>Return Book</span>
            </a>

            <a href="{{ route('admin.members') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-regular fa-id-badge w-6"></i>
                <span>Members</span>
            </a>

            <a href="{{ route('admin.reservations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">
                <i class="fa-solid fa-list-check text-lg"></i>
                <span>Reservations List</span>
            </a>

            <a href="{{ route('admin.reports') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-chart-pie w-6"></i>
                <span>Reports</span>
            </a>
            </nav>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="h-16 bg-blue-800 text-white flex items-center justify-between px-6 shadow-sm">
            <div class="flex items-center">
                <h1 class="text-lg font-semibold tracking-wider">DASHBOARD</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <button class="text-blue-200 hover:text-white transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                </button>
                <div id="userMenuButton" class="flex items-center space-x-2 bg-blue-900 px-3 py-1.5 rounded-full cursor-pointer">
                    <div class="w-7 h-7 bg-white rounded-full flex items-center justify-center text-blue-800 font-bold text-sm">
                        A
                    </div>
                    <span class="text-sm font-medium">Librarian</span>
                    <i class="fa-solid fa-chevron-down text-xs ml-1 text-blue-300"></i>
                </div>
                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-1 z-50">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-gray-50 flex items-center space-x-2 font-medium">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
            </div>
        </header>
        <main class="flex-1 p-6 overflow-y-auto">
            
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                <span class="text-sm font-medium text-gray-500">{{ now()->format('M d, Y') }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-lg bg-blue-500 text-white flex items-center justify-center text-2xl shadow-sm">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Total Books</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalBooks }}</h3>
                        <p class="text-xs text-gray-400 mt-1">All books in library</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-2xl shadow-sm">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Available Books</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $availableBooks }}</h3>
                        <p class="text-xs text-gray-400 mt-1">Currently available</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-lg bg-purple-500 text-white flex items-center justify-center text-2xl shadow-sm">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Borrowed Books</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalBorrowed }}</h3>
                        <p class="text-xs text-gray-400 mt-1">Currently borrowed</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-lg bg-orange-400 text-white flex items-center justify-center text-2xl shadow-sm">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500">Total Members</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalMembers }}</h3>
                        <p class="text-xs text-gray-400 mt-1">Registered members</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white">
                    <h3 class="text-lg font-bold text-gray-800">Recent Activities</h3>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded transition-colors">
                        View All
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-sm border-b border-gray-100">
                                <th class="px-6 py-4 font-semibold">ID</th>
                                <th class="px-6 py-4 font-semibold">Activity</th>
                                <th class="px-6 py-4 font-semibold">User</th>
                                <th class="px-6 py-4 font-semibold">Date & Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentActivities as $activity)
                                @php
                                    $bookTitle = addslashes($activity->book->title ?? 'Unknown Book');
                                    $memberName = addslashes($activity->user->full_name ?? 'Unknown User');
                                    $dueDate = $activity->due_date ? $activity->due_date->format('M d, Y') : 'N/A';
                                @endphp

                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm font-mono text-gray-700">
                                        {{ $activity->user->member_id ?? 'N/A' }}
                                    </td>
                                    
                                    <td class="px-6 py-4 text-sm">
                                        @if($activity->status === 'active')
                                            <button onclick="openActivityModal('Borrow Book', '{{ $bookTitle }}', '{{ $memberName }}', '{{ $dueDate }}')" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition-colors cursor-pointer focus:outline-none">
                                                <i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Book Borrowed
                                            </button>
                                        @else
                                            <button onclick="openActivityModal('Return Book', '{{ $bookTitle }}', '{{ $memberName }}', 'Returned')" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 transition-colors cursor-pointer focus:outline-none">
                                                <i class="fa-solid fa-arrow-right-to-bracket mr-1.5"></i> Book Returned
                                            </button>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 text-sm text-gray-800 font-medium">
                                        {{ $activity->user->full_name ?? 'Unknown User' }}
                                    </td>
                                    
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $activity->updated_at->format('M d, Y h:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 text-sm">
                                        <i class="fa-solid fa-inbox text-2xl mb-2 block text-gray-300"></i>
                                        No recent activities found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($totalActivityCount > 5)
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                        @if(!request()->has('view_all'))
                            <a href="{{ route('admin.admin_dashboard', ['view_all' => 'true']) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition-colors flex items-center">
                                View All Activities (Up to 15) <i class="fa-solid fa-chevron-down ml-1.5"></i>
                            </a>
                        @else
                            <a href="{{ route('admin.admin_dashboard') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700 transition-colors flex items-center">
                                Show Less <i class="fa-solid fa-chevron-up ml-1.5"></i>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

        </main>
    </div>

    <div id="activityModal" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 w-full max-w-md transform scale-95 transition-transform duration-300 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-800">Transaction Details</h3>
                <button onclick="closeActivityModal()" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Book Title</p>
                    <p id="modalBookName" class="text-base text-gray-800 font-medium bg-gray-50 px-3 py-2 rounded-lg border border-gray-100"></p>
                </div>
                
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Member Name</p>
                    <p id="modalMemberName" class="text-base text-gray-800 font-medium bg-gray-50 px-3 py-2 rounded-lg border border-gray-100"></p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Due Date Status</p>
                    <p id="modalDueDate" class="text-base font-medium px-3 py-2 rounded-lg border"></p>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
                <button onclick="closeActivityModal()" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 px-5 py-2 rounded-lg font-medium transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        // --- Modal Control Script ---
        const modal = document.getElementById('activityModal');
        const modalContainer = modal.querySelector('div');

        function openActivityModal(type, book, member, date) {
            document.getElementById('modalTitle').innerText = type + " Record";
            document.getElementById('modalBookName').innerText = book;
            document.getElementById('modalMemberName').innerText = member;
            
            const dateElement = document.getElementById('modalDueDate');
            dateElement.innerText = date;
            
            if (date === 'Returned') {
                dateElement.className = "text-base font-medium px-3 py-2 rounded-lg border bg-green-50 text-green-700 border-green-200";
            } else {
                dateElement.className = "text-base font-medium px-3 py-2 rounded-lg border bg-amber-50 text-amber-700 border-amber-200";
            }

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalContainer.classList.remove('scale-95');
            }, 10);
        }

        function closeActivityModal() {
            modal.classList.add('opacity-0');
            modalContainer.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300); 
        }

        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeActivityModal();
            }
        });

        // --- Your User Menu Dropdown Script ---
        const menuButton = document.getElementById('userMenuButton');
        const dropdown = document.getElementById('userDropdown');

        if (menuButton && dropdown) {
            menuButton.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', () => {
                dropdown.classList.add('hidden');
            });
        }
    </script>
</body>
</html>