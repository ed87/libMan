<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cataloguer Dashboard - Ewket Birhan Library</title>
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

            <a href="{{ route('cataloguer.books.create') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-plus-to-list w-6"></i>
                <span>Add Book</span>
            </a>

            <a href="{{ route('books.search') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-magnifying-glass w-6"></i>
                <span>Search Book</span>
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
                
                <div class="relative">
                    <div id="userMenuButton" class="flex items-center space-x-2 bg-blue-900 px-3 py-1.5 rounded-full cursor-pointer select-none">
                        <div class="w-7 h-7 bg-white rounded-full flex items-center justify-center text-blue-800 font-bold text-sm">
                            C
                        </div>
                        <span class="text-sm font-medium">Cataloguer</span>
                        <i class="fa-solid fa-chevron-down text-xs ml-1 text-blue-300"></i>
                    </div>

                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-1 z-50 text-gray-700">
                        <a href="{{ route('cataloguer.password.form') }}" class="px-4 py-2.5 text-sm hover:bg-gray-50 flex items-center space-x-2 font-medium transition-colors">
                            <i class="fa-solid fa-key text-gray-400"></i>
                            <span>Change Password</span>
                        </a>
                        
                        <hr class="border-gray-100">

                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-gray-50 flex items-center space-x-2 font-medium transition-colors">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
                </div>
        </header>

        <main class="flex-1 p-6 overflow-y-auto">
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            @endif
            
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
                        <tbody class="text-sm text-gray-700 divide-y divide-gray-50">
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                    No recent activities to display.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script>
        const menuButton = document.getElementById('userMenuButton');
        const dropdown = document.getElementById('userDropdown');

        menuButton.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', () => {
            dropdown.classList.add('hidden');
        });
    </script>
</body>
</html>