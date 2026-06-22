<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard — Ewuket Birhan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">

    <!-- Member Sidebar Navigation -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center justify-center border-b border-gray-100">
            <span class="text-xl font-bold text-blue-700 tracking-wide">
                <i class="fa-solid fa-book-open mr-2"></i>Ewket Birhan
            </span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <!-- 1. Dashboard Link -->
            <a href="{{ route('member.dashboard') }}" class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-house w-6"></i>
                <span>Dashboard</span>
            </a>

            <!-- 2. Search Book Link -->
            <a href="{{ route('books.search') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-magnifying-glass w-6"></i>
                <span>Search Book</span>
            </a>

            <!-- 3. Reserve Book Link (Placeholder) -->
            <a href="{{ route('member.reservations.index') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-bookmark w-6"></i>
                <span>Reserve Book</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content Panel Wrapper -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Member Header Navbar -->
        <header class="h-16 bg-blue-800 text-white flex items-center justify-between px-6 shadow-sm">
            <div class="flex items-center">
                <h1 class="text-lg font-semibold tracking-wider">MEMBER PORTAL</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <div id="userMenuButton" class="flex items-center space-x-2 bg-blue-900 px-3 py-1.5 rounded-full cursor-pointer select-none">
                        <div class="w-7 h-7 bg-white rounded-full flex items-center justify-center text-blue-800 font-bold text-sm">
                            M
                        </div>
                        <span class="text-sm font-medium">{{ auth()->user()->full_name ?? 'Library Member' }}</span>
                        <i class="fa-solid fa-chevron-down text-xs ml-1 text-blue-300"></i>
                    </div>

                    <!-- Log Out Dropdown -->
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-1 z-50 text-gray-700">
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

        <!-- Main Workspace Frame -->
        <main class="flex-1 p-6 overflow-y-auto bg-gray-50">
            
            <!-- Welcome Greeting -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Welcome Back, {{ auth()->user()->full_name ?? 'Reader' }}!</h2>
                <p class="text-sm text-gray-500">Explore our digital collection and discover your next great read.</p>
            </div>

            <!-- Library Collection Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
                
                <!-- Total Books Card -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 flex items-center space-x-5">
                    <div class="bg-blue-100 text-blue-600 rounded-xl p-4">
                        <i class="fa-solid fa-book text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Total Library Collection</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ number_format($totalBooks) }}</p>
                    </div>
                </div>

                <!-- Available Books Card -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 flex items-center space-x-5">
                    <div class="bg-green-100 text-green-600 rounded-xl p-4">
                        <i class="fa-solid fa-book-open text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Books Available on Shelves</p>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ number_format($availableBooks) }}</p>
                    </div>
                </div>

            </div>

            <!-- Quick Actions Options Section -->
            <div class="mt-8">
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Quick Shortcuts</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-4xl">
                    <a href="{{ route('books.search') }}" class="p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:border-blue-400 hover:shadow-md transition-all flex items-center justify-between group">
                        <div class="flex items-center space-x-3">
                            <i class="fa-solid fa-magnifying-glass text-blue-500 text-lg"></i>
                            <span class="font-medium text-gray-800 group-hover:text-blue-600">Browse Catalog & Search Books</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-gray-300 group-hover:text-blue-500 transition-colors"></i>
                    </a>
                </div>
            </div>

        </main>
    </div>

    <!-- Dropdown Core Javascript Handling Engine -->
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