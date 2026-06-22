<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book - Ewket Birhan Library</title>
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
            Library System
        </div>
        <nav class="flex-1 px-4 py-2 space-y-2 overflow-y-auto">
            <a href="{{ route('cataloguer.dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-grid-2 w-6 text-lg"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-plus w-6 text-lg"></i>
                <span>Add Book</span>
            </a>
            <a href="{{ route('books.search') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-magnifying-glass w-6 text-lg"></i>
                <span>Search Book</span>
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100 text-center text-xs text-gray-400">
            &copy; 2026 Ewket Birhan Library System
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <header class="h-24 bg-blue-600 text-white flex flex-col justify-center px-8 shadow-sm">
            <h1 class="text-2xl font-semibold tracking-wide">Add New Book</h1>
            <div class="text-sm text-blue-100 mt-1">
                <a href="{{ route('cataloguer.dashboard') }}" class="hover:underline">Dashboard</a> / Add Book
            </div>
        </header>

        <main class="flex-1 p-8 overflow-y-auto">
            
            <div class="max-w-5xl mx-auto">
                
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
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Please fix the following validation errors:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm space-y-0.5 opacity-90">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <form action="{{ route('cataloguer.books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Title *</label>
                                <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter book title" class="w-full px-4 py-2.5 border @error('title') border-red-400 focus:ring-red-500/20 @else border-gray-300 focus:ring-blue-500/20 @enderror rounded-lg outline-none focus:ring-2 focus:border-blue-500 transition-all text-gray-800" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Author *</label>
                                <input type="text" name="author" value="{{ old('author') }}" placeholder="Enter author name" class="w-full px-4 py-2.5 border @error('author') border-red-400 focus:ring-red-500/20 @else border-gray-300 focus:ring-blue-500/20 @enderror rounded-lg outline-none focus:ring-2 focus:border-blue-500 transition-all text-gray-800" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">ISBN * <span class="text-xs font-normal text-gray-400">(Must be 13 digits)</span></label>
                                <input type="text" name="isbn" value="{{ old('isbn') }}" placeholder="Enter 13-digit ISBN" class="w-full px-4 py-2.5 border @error('isbn') border-red-400 focus:ring-red-500/20 @else border-gray-300 focus:ring-blue-500/20 @enderror rounded-lg outline-none focus:ring-2 focus:border-blue-500 transition-all font-mono text-gray-800" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Publication Year *</label>
                                <input type="number" name="publication_year" value="{{ old('publication_year') }}" placeholder="Enter year" class="w-full px-4 py-2.5 border @error('publication_year') border-red-400 focus:ring-red-500/20 @else border-gray-300 focus:ring-blue-500/20 @enderror rounded-lg outline-none focus:ring-2 focus:border-blue-500 transition-all text-gray-800" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Publisher</label>
                                <input type="text" name="publisher" value="{{ old('publisher') }}" placeholder="Enter publisher" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-800">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Edition</label>
                                <input type="text" name="edition" value="{{ old('edition') }}" placeholder="Enter edition" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-800">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category</label>
                                <select name="category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all bg-white text-gray-700">
                                    <option value="" disabled selected>Select category</option>
                                    <option value="fiction" {{ old('category') == 'fiction' ? 'selected' : '' }}>Fiction</option>
                                    <option value="science" {{ old('category') == 'science' ? 'selected' : '' }}>Science</option>
                                    <option value="history" {{ old('category') == 'history' ? 'selected' : '' }}>History</option>
                                    <option value="technology" {{ old('category') == 'technology' ? 'selected' : '' }}>Technology</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Number of Copies</label>
                                <input type="number" name="number_of_copies" value="{{ old('number_of_copies', 1) }}" min="1" placeholder="Enter number of copies" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-800">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Book Cover Image</label>
                                <input type="file" name="cover_image" accept="image/*" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all bg-white text-gray-700">
                                <p class="text-xs text-gray-400 mt-1.5">Recommended: 2:3 aspect ratio (e.g., 600×900px), JPG or WebP format.</p>
                            </div>

                        </div>

                        <div class="flex justify-end space-x-4 border-t border-gray-100 mt-8 pt-6">
                            <button type="submit" id="addBookBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition-colors cursor-pointer">
                                Add Book
                            </button>
                            <a href="{{ route('cataloguer.dashboard') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-medium px-6 py-2.5 rounded-lg transition-colors text-center">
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
        const submitBtn = document.getElementById('addBookBtn');
        const requiredInputs = form.querySelectorAll('[required]');

        function checkFormValidity() {
            let isValid = true;
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                }
            });
            
            if (isValid) {
                submitBtn.removeAttribute('disabled');
                submitBtn.className = "bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition-colors cursor-pointer";
            } else {
                submitBtn.setAttribute('disabled', 'disabled');
                submitBtn.className = "bg-gray-300 text-gray-500 font-medium px-6 py-2.5 rounded-lg cursor-not-allowed";
            }
        }

        // Initialize checks on keyup and change
        requiredInputs.forEach(input => {
            input.addEventListener('input', checkFormValidity);
            input.addEventListener('change', checkFormValidity);
        });

        // Run immediately on page load to set initial state
        checkFormValidity();
    </script>
</body>
</html>