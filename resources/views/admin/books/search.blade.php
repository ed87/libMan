<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Catalog - Ewket Birhan Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-6xl mx-auto space-y-6">

                <div class="bg-blue-600 px-6 py-5 text-white rounded-xl shadow-sm flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-bold">Search Book</h2>
                        <p class="text-xs text-blue-100 opacity-90 mt-0.5">Search by title, ISBN, or author</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded transition-colors flex items-center space-x-2">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                    <form action="{{ route('books.search') }}" method="GET" class="flex gap-3">
                        <div class="relative flex-1">
                            <input type="text" name="query" value="{{ request('query') }}" placeholder="Enter book title, ISBN, or author..." class="w-full pl-4 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg outline-none focus:border-blue-500 focus:bg-white transition-all text-sm text-gray-700">
                        </div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors flex items-center space-x-2 shadow-sm cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Search</span>
                        </button>
                    </form>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse($books as $book)
                        @php
                            // Determine availability state indicators
                            $isAvailable = $book->number_of_copies > 0;
                            
                            // Image resolution fallback handler
                            $imagePath = $book->cover_image && file_exists(public_path('images/covers/' . $book->cover_image))
                                ? asset('images/covers/' . $book->cover_image)
                                : 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=400'; // Sleek default book mockup fallback
                        @endphp

                        <div onclick="showBookDetails('{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', '{{ $book->isbn }}', '{{ addslashes($book->category ?? 'General') }}', '{{ addslashes($book->publisher ?? 'N/A') }}', '{{ $book->number_of_copies }}', '{{ $imagePath }}', '{{ $isAvailable ? 'Available' : 'Unavailable' }}')" 
                             class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-col justify-between hover:shadow-md transition-all duration-200 cursor-pointer group">
                            
                            <div>
                                <div class="w-full h-48 bg-gray-100 rounded-lg overflow-hidden relative">
                                    <img src="{{ $imagePath }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>

                                <h3 class="text-base font-bold text-gray-800 mt-3 truncate group-hover:text-blue-600 transition-colors">{{ $book->title }}</h3>
                                <p class="text-xs text-gray-400 mt-0.5 font-medium">{{ $book->author }}</p>
                            </div>

                            <div class="mt-4">
                                @if($isAvailable)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                                        Available
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                        Currently Unavailable
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white border border-gray-200 rounded-xl p-12 text-center text-gray-400">
                            <i class="fa-solid fa-book-open text-4xl mb-3 text-gray-300 block"></i>
                            <p class="text-sm font-semibold max-w-md mx-auto text-gray-500">No books found matching your search. Please check your spelling or try different keywords.</p>
                            @if(request('query'))
                                <a href="{{ route('books.search') }}" class="inline-block mt-3 text-xs text-blue-600 font-bold hover:underline">Reset Filter</a>
                            @endif
                        </div>
                    @endforelse
                </div>

            </div>
        </main>
    </div>

    <div id="catalogDetailModal" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 w-full max-w-lg transform scale-95 transition-transform duration-300 overflow-hidden flex flex-col md:flex-row">
            
            <div class="w-full md:w-2/5 bg-gray-50 flex items-center justify-center p-4 border-b md:border-b-0 md:border-r border-gray-100">
                <img id="detailModalImage" src="" alt="Cover" class="w-full max-h-56 md:max-h-full object-cover rounded-lg shadow-sm">
            </div>

            <div class="w-full md:w-3/5 flex flex-col justify-between">
                <div class="p-6 space-y-3.5">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 id="detailModalTitle" class="text-lg font-bold text-gray-800"></h3>
                            <p id="detailModalAuthor" class="text-xs font-semibold text-gray-400 mt-0.5"></p>
                        </div>
                        <button onclick="closeBookModal()" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5 pt-2 text-xs">
                        <div>
                            <p class="text-gray-400 font-bold uppercase tracking-wider">Category</p>
                            <p id="detailModalCategory" class="font-semibold text-gray-700 mt-0.5"></p>
                        </div>
                        <div>
                            <p class="text-gray-400 font-bold uppercase tracking-wider">Publisher</p>
                            <p id="detailModalPublisher" class="font-semibold text-gray-700 mt-0.5 truncate"></p>
                        </div>
                        <div>
                            <p class="text-gray-400 font-bold uppercase tracking-wider">Stock Available</p>
                            <p id="detailModalCopies" class="font-semibold text-gray-700 mt-0.5"></p>
                        </div>
                        <div>
                            <p class="text-gray-400 font-bold uppercase tracking-wider">ISBN Number</p>
                            <p id="detailModalISBN" class="font-mono font-bold text-gray-700 mt-0.5"></p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <span id="detailModalStatusBadge" class="inline-block px-2.5 py-1 rounded-full text-xs font-bold"></span>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
                    <button onclick="closeBookModal()" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 px-4 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                        Close Catalog Entry
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        const infoModal = document.getElementById('catalogDetailModal');
        const modalInnerFrame = infoModal.querySelector('div');

        function showBookDetails(title, author, isbn, category, publisher, copies, imgSrc, status) {
            document.getElementById('detailModalTitle').innerText = title;
            document.getElementById('detailModalAuthor').innerText = "By " + author;
            document.getElementById('detailModalISBN').innerText = isbn;
            document.getElementById('detailModalCategory').innerText = category;
            document.getElementById('detailModalPublisher').innerText = publisher;
            document.getElementById('detailModalCopies').innerText = copies + " units";
            document.getElementById('detailModalImage').src = imgSrc;

            const badge = document.getElementById('detailModalStatusBadge');
            badge.innerText = status;
            if(status === 'Available') {
                badge.className = "inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200";
            } else {
                badge.className = "inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200";
            }

            infoModal.classList.remove('hidden');
            setTimeout(() => {
                infoModal.classList.remove('opacity-0');
                modalInnerFrame.classList.remove('scale-95');
            }, 10);
        }

        function closeBookModal() {
            infoModal.classList.add('opacity-0');
            modalInnerFrame.classList.add('scale-95');
            setTimeout(() => {
                infoModal.classList.add('hidden');
            }, 300);
        }

        infoModal.addEventListener('click', function(e) {
            if (e.target === infoModal) closeBookModal();
        });
    </script>
</body>
</html>