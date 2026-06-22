<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Member - Ewket Birhan Library</title>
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
            <a href="{{ route('admin.admin_dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-house w-6"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.members') }}" class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-users w-6"></i>
                <span>Manage Members</span>
            </a>

            <a href="{{ route('admin.borrows.create') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-book-bookmark w-6"></i>
                <span>Borrow Book</span>
            </a>

            <a href="{{ route('admin.returns.index') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-right-left w-6"></i>
                <span>Return Book</span>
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
                <h1 class="text-lg font-semibold tracking-wider">MEMBER MANAGEMENT</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <button class="text-blue-200 hover:text-white transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                </button>
                
                <div class="relative">
                    <div id="userMenuButton" class="flex items-center space-x-2 bg-blue-900 px-3 py-1.5 rounded-full cursor-pointer select-none">
                        <div class="w-7 h-7 bg-white rounded-full flex items-center justify-center text-blue-800 font-bold text-sm">
                            A
                        </div>
                        <span class="text-sm font-medium">Admin</span>
                        <i class="fa-solid fa-chevron-down text-xs ml-1 text-blue-300"></i>
                    </div>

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

        <main class="flex-1 p-6 overflow-y-auto bg-gray-50">
            
            <div class="max-w-2xl mx-auto bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-4">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fa-solid fa-user-pen mr-2 text-blue-600"></i>Update Account details ({{ $member->member_id ?? 'No ID' }})
                    </h3>
                    <a href="{{ route('admin.members') }}" class="text-sm text-gray-500 hover:text-gray-700">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Cancel
                    </a>
                </div>

                <form action="{{ route('admin.members.update', $member->id) }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg text-sm">
                            <p class="font-bold mb-1">Please correct the following errors:</p>
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $member->full_name ?? $member->name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $member->email) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number', $member->phone_number) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">System Account Role</label>
                        <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" required>
                            <option value="member" {{ old('role', strtolower($member->role)) === 'member' ? 'selected' : '' }}>Library Member</option>
                            <option value="cataloguer" {{ old('role', strtolower($member->role)) === 'cataloguer' ? 'selected' : '' }}>Cataloguer</option>
                        </select>
                    </div>

                    <div class="pt-4 flex justify-end space-x-2">
                        <a href="{{ route('admin.members') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors text-sm">Cancel</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors text-sm">Save Changes</button>
                    </div>
                </form>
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