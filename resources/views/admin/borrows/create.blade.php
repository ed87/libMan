<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Borrow Record - Ewket Birhan Library</title>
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
        <div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-4">
            Administrative Suite
        </div>
        <nav class="flex-1 px-4 py-2 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.admin_dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-chart-pie w-6 text-lg"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.members') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-users w-6 text-lg"></i>
                <span>Manage Members</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-hand-holding-hand w-6 text-lg"></i>
                <span>Borrow Book</span>
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100 text-center text-xs text-gray-400">
            &copy; 2026 Ewket Birhan Library System
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="h-24 bg-blue-600 text-white flex flex-col justify-center px-8 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-wide">Borrow Book</h1>
            <div class="text-sm text-blue-100 mt-1">
                <a href="{{ route('admin.admin_dashboard') }}" class="hover:underline">Dashboard</a> / Book Issue Transaction
            </div>
        </header>

        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-3xl mx-auto">
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl shadow-sm flex items-center space-x-3">
                        <div class="w-7 h-7 rounded-full bg-green-500 text-white flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-check text-sm"></i>
                        </div>
                        <span class="font-semibold text-base">{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl shadow-sm">
                        <div class="font-semibold mb-1 flex items-center space-x-2">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Transaction Denied:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm space-y-0.5 opacity-90">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <form action="{{ route('admin.borrows.store') }}" method="POST">
                        @csrf
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Member ID *</label>
                                <input type="text" name="member_id" value="{{ old('member_id') }}" placeholder="e.g., LIBMEM001" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-mono uppercase text-gray-800" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Book ISBN *</label>
                                <input type="text" name="isbn" value="{{ old('isbn') }}" placeholder="Enter 13-digit book ISBN" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-mono text-gray-800" required>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4 border-t border-gray-100 mt-8 pt-6">
                            <button type="submit" id="confirmBorrowBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition-colors cursor-pointer">
                                Confirm Borrow
                            </button>
                            <a href="{{ route('admin.admin_dashboard') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-medium px-6 py-2.5 rounded-lg transition-colors text-center">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>

    <script>
        const form = document.querySelector('form');
        const submitBtn = document.getElementById('confirmBorrowBtn');
        const requiredInputs = form.querySelectorAll('[required]');

        function validateInputs() {
            let baseFlag = true;
            requiredInputs.forEach(el => {
                if(!el.value.trim()) baseFlag = false;
            });

            if(baseFlag) {
                submitBtn.removeAttribute('disabled');
                submitBtn.className = "bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition-colors cursor-pointer";
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
                submitBtn.className = "bg-gray-300 text-gray-500 font-medium px-6 py-2.5 rounded-lg cursor-not-allowed";
            }
        }

        requiredInputs.forEach(el => {
            el.addEventListener('input', validateInputs);
        });

        validateInputs();
    </script>
</body>
</html>