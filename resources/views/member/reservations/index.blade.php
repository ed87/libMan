<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve a Book — Ewuket Birhan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ── Page Header ──────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Reserve a Book</h1>
            <p class="text-sm text-gray-500 mt-0.5">Search for a book and join the waiting queue</p>
        </div>
        <a href="{{ route('member.dashboard') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-lg text-sm transition-colors flex items-center gap-2 w-fit">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>
    </div>

    {{-- ── Flash Messages ────────────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 border-l-4 border-l-green-500 text-green-700 rounded-lg flex items-start justify-between gap-3">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-green-500 mt-0.5"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600 mt-0.5">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 border-l-4 border-l-red-500 text-red-700 rounded-lg flex items-start justify-between gap-3">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 mt-0.5">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    {{-- ── NFR-1.3 Active Reservation Warning Banner ────────────────────────── --}}
    @if($hasActiveReservation)
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg flex items-center gap-3">
            <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
            <div>
                <p class="text-sm font-semibold text-amber-800">You already have an active reservation</p>
                <p class="text-xs text-amber-600 mt-0.5">You may only hold 1 reservation at a time. Cancel your current reservation below to reserve a different book.</p>
            </div>
        </div>
    @endif

    {{-- ── Search Form ───────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i class="fa-solid fa-magnifying-glass text-blue-500"></i>
            Search for a Book
        </h2>
        <form method="GET" action="{{ route('member.reservations.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400 pointer-events-none">
                    <i class="fa-solid fa-search text-sm"></i>
                </span>
                <input type="text"
                       name="search"
                       value="{{ $query }}"
                       placeholder="Search by title, author, ISBN or category..."
                       class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400">
            </div>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm transition-colors flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-search"></i>
                <span>Search</span>
            </button>
        </form>
    </div>

    {{-- ── Search Results ────────────────────────────────────────────────────── --}}
    @if($query)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                    <i class="fa-solid fa-book-open text-blue-500"></i>
                    Results for "{{ $query }}"
                    <span class="text-xs font-medium bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">
                        {{ $books->count() }} found
                    </span>
                </h2>
            </div>

            @if($books->isEmpty())
                <div class="p-10 text-center">
                    <i class="fa-solid fa-book text-4xl text-gray-200 mb-3"></i>
                    <p class="text-gray-400 text-sm">No books found matching your search.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($books as $book)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-gray-50/50 transition-colors">

                        {{-- Book info --}}
                        <div class="flex items-start gap-4">
                            {{-- Cover image or placeholder --}}
                            <div class="flex-shrink-0 w-12 h-16 rounded-lg overflow-hidden bg-blue-50 flex items-center justify-center border border-blue-100">
                                @if($book->cover_image)
                                    <img src="{{ asset('images/covers/' . $book->cover_image) }}"
                                         alt="{{ $book->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-book text-blue-300 text-xl"></i>
                                @endif
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $book->title }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $book->author }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">ISBN: {{ $book->isbn }}</p>
                                @if($book->category)
                                    <span class="inline-block mt-1.5 text-xs bg-purple-50 text-purple-600 border border-purple-100 px-2 py-0.5 rounded-full">
                                        {{ $book->category }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Availability + Reserve action --}}
                        <div class="flex flex-col items-end gap-3 flex-shrink-0">

                            {{-- Availability badge --}}
                            @if($book->available_copies > 0)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-green-50 text-green-700 border border-green-100 px-3 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
                                    {{ $book->available_copies }} cop{{ $book->available_copies === 1 ? 'y' : 'ies' }} available
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-red-50 text-red-600 border border-red-100 px-3 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span>
                                    All copies borrowed
                                    @if($book->queue_count > 0)
                                        · {{ $book->queue_count }} waiting
                                    @endif
                                </span>
                            @endif

                            {{-- Reserve button --}}
                            @if($book->available_copies === 0)
                                @if($book->already_reserved)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100 px-3 py-1.5 rounded-lg">
                                        <i class="fa-solid fa-clock"></i>
                                        Already Reserved
                                    </span>
                                @elseif($hasActiveReservation)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium bg-gray-50 text-gray-400 border border-gray-100 px-3 py-1.5 rounded-lg cursor-not-allowed">
                                        <i class="fa-solid fa-ban"></i>
                                        Reservation Limit Reached
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('member.reservations.store') }}">
                                        @csrf
                                        <input type="hidden" name="isbn" value="{{ $book->isbn }}">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg transition-colors shadow-sm">
                                            <i class="fa-solid fa-bookmark"></i>
                                            Reserve This Book
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium bg-gray-50 text-gray-400 border border-gray-100 px-3 py-1.5 rounded-lg">
                                    <i class="fa-solid fa-info-circle"></i>
                                    Borrow directly — no need to reserve
                                </span>
                            @endif

                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- ── My Active Reservations ────────────────────────────────────────────── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-bookmark text-amber-500"></i>
                My Active Reservations
                <span class="text-xs font-medium bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full">
                    {{ $myReservations->count() }} / 1
                </span>
            </h2>
            <p class="text-xs text-gray-400 mt-0.5">You are allowed a maximum of 1 active reservation at a time</p>
        </div>

        @if($myReservations->isEmpty())
            <div class="p-10 text-center">
                <i class="fa-solid fa-bookmark text-4xl text-gray-200 mb-3"></i>
                <p class="text-gray-400 text-sm font-medium">No active reservations</p>
                <p class="text-gray-300 text-xs mt-1">Search for an unavailable book above to join its waiting queue</p>
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($myReservations as $reservation)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-14 rounded-lg overflow-hidden bg-amber-50 flex items-center justify-center border border-amber-100">
                            @if($reservation->book->cover_image ?? false)
                                <img src="{{ asset('images/covers/' . $reservation->book->cover_image) }}"
                                     alt="{{ $reservation->book->title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-book text-amber-300"></i>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $reservation->book->title ?? 'N/A' }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $reservation->book->author ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-400 font-mono mt-0.5">ISBN: {{ $reservation->isbn }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                Reserved on {{ $reservation->reserved_at->format('M d, Y \a\t h:i A') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-2 flex-shrink-0">

                        {{-- Queue position badge --}}
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold
                            {{ $reservation->queue_position === 1
                                ? 'bg-green-50 text-green-700 border border-green-100'
                                : 'bg-blue-50 text-blue-700 border border-blue-100' }}
                            px-3 py-1 rounded-full">
                            <i class="fa-solid fa-hashtag text-xs"></i>
                            {{ $reservation->queue_position === 1 ? 'Next in queue!' : 'Position #' . $reservation->queue_position . ' in queue' }}
                        </span>

                        {{-- Cancel button --}}
                        <form method="POST"
                              action="{{ route('member.reservations.cancel', $reservation->id) }}"
                              onsubmit="return confirm('Are you sure you want to cancel this reservation?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="fa-solid fa-xmark"></i>
                                Cancel Reservation
                            </button>
                        </form>

                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
</body>
</html>