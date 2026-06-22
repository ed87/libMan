<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Return - Ewket Birhan Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden font-sans">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center justify-center border-b border-gray-100">
            <span class="text-xl font-bold text-blue-700 tracking-wide"><i class="fa-solid fa-book-open mr-2"></i>Ewket Birhan</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('admin.admin_dashboard') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-chart-pie w-6 text-lg"></i><span>Dashboard</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium transition-colors">
                <i class="fa-solid fa-rotate-left w-6 text-lg"></i><span>Return Book</span>
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="h-16 bg-white border-b border-gray-200 flex items-center px-8 shadow-sm">
            <h1 class="text-xl font-bold text-gray-800">Return Asset Handling Center</h1>
        </header>

        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-4xl mx-auto space-y-6">

                @if(session('success'))
                    <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl font-semibold flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl font-semibold">
                        @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                    </div>
                @endif

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-blue-600 px-6 py-4 text-white">
                        <h2 class="text-lg font-semibold">Return Book</h2>
                        <p class="text-xs text-blue-100 opacity-90">Process book returns and update inventory metrics</p>
                    </div>
                    
                    <form action="{{ route('admin.returns.index') }}" method="GET" class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Member Name *</label>
                                <input type="text" name="member_name" value="{{ request('member_name') }}" placeholder="Enter full member name" class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Book Name *</label>
                                <input type="text" name="book_name" value="{{ request('book_name') }}" placeholder="Enter book title" class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-500" required>
                            </div>
                        </div>
                        <div class="flex space-x-3 pt-2">
                            <button type="submit" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-5 py-2 rounded-lg font-semibold text-sm transition-colors shadow-sm cursor-pointer">
                                Retrieve Loan Record
                            </button>
                        </div>
                    </form>
                </div>

                @if($loan)
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-6">
                        <h3 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-2">Loan Record Details</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase">Book Title</p>
                                <p class="text-base text-gray-800 font-medium">{{ $loan->book->title ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase">Borrower</p>
                                <p class="text-base text-gray-800 font-medium">{{ $loan->user->full_name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase">Member ID</p>
                                <p class="text-base font-mono text-gray-800">{{ $loan->member_id }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-semibold uppercase">Due Date</p>
                                <p class="text-base text-gray-800 font-medium">{{ \Carbon\Carbon::parse($loan->due_date)->format('Y-m-d') }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Status</p>
                            @if($daysOverdue > 0)
                                <span class="px-3 py-1 bg-red-50 text-red-700 border border-red-200 rounded-full text-xs font-bold inline-block">
                                    Overdue - {{ $daysOverdue }} days
                                </span>
                            @else
                                <span class="px-3 py-1 bg-green-50 text-green-700 border border-green-200 rounded-full text-xs font-bold inline-block">
                                    Active - Fine Free Window
                                </span>
                            @endif
                        </div>

                        @if($daysOverdue > 0)
                            <div class="bg-red-50/60 border border-red-100 rounded-xl p-5 space-y-4">
                                <h4 class="text-sm font-bold text-red-800"><i class="fa-solid fa-calculator mr-1.5"></i>Fine Calculation (UC006)</h4>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <p class="text-gray-500">Days Overdue</p>
                                        <p class="font-bold text-gray-800">{{ $daysOverdue }} days</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Fine Rate</p>
                                        <p class="font-bold text-gray-800">20 birr/day</p>
                                    </div>
                                </div>
                                <div class="pt-2 border-t border-red-200/40">
                                    <p class="text-xs text-red-600 font-bold uppercase tracking-wider">Total Fine Amount</p>
                                    <p class="text-2xl font-black text-red-700">{{ $fineAmount }} birr</p>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('admin.returns.process', $loan->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="fine_amount" value="{{ $fineAmount }}">

                            <label class="flex items-center space-x-2.5 cursor-pointer py-1 select-none">
                                <input type="checkbox" name="is_damaged" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="text-sm font-semibold text-gray-700">Mark as Damaged (triggers assessment damage fee penalty)</span>
                            </label>

                            <div class="flex space-x-3 pt-4 border-t border-gray-100">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg text-sm transition-colors shadow-sm cursor-pointer">
                                    Process Return
                                </button>
                                <a href="{{ route('admin.returns.index') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-6 py-2 rounded-lg text-sm transition-colors font-medium">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                @endif

            </div>
        </main>
    </div>
</body>
</html>