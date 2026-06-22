@extends('layouts.cataloguer')
@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8 flex justify-center items-center">
    <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-md border border-gray-100">
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Change Cataloguer Password</h2>
            <p class="text-sm text-gray-500 mt-1">Search for the cataloguer by their unique ID to update account credentials.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg mb-6 flex items-start shadow-sm animate-fade-in">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6 shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-semibold text-red-800">Please fix the validation errors below.</p>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('cataloguer.password.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="cataloguer_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Cataloguer ID *</label>
                <input type="text" 
                       id="cataloguer_id"
                       name="cataloguer_id" 
                       value="{{ old('cataloguer_id') }}" 
                       placeholder="e.g., CAT-0042" 
                       class="w-full px-4 py-2.5 border @error('cataloguer_id') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-gray-300 focus:ring-blue-500/20 focus:border-blue-500 @enderror rounded-lg outline-none focus:ring-2 transition-all text-gray-800 font-medium placeholder-gray-400" 
                       required>
                @error('cataloguer_id') 
                    <p class="text-xs text-red-500 font-medium mt-1.5 flex items-center">
                        <span class="mr-1">⚠️</span> {{ $message }}
                    </p> 
                @enderror
            </div>

            <div>
                <label for="old_password" class="block text-sm font-semibold text-gray-700 mb-1.5">Old Password *</label>
                <input type="password" 
                       id="old_password"
                       name="old_password" 
                       placeholder="••••••••" 
                       class="w-full px-4 py-2.5 border @error('old_password') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-gray-300 focus:ring-blue-500/20 focus:border-blue-500 @enderror rounded-lg outline-none focus:ring-2 transition-all text-gray-800 placeholder-gray-400" 
                       required>
                @error('old_password') 
                    <p class="text-xs text-red-500 font-medium mt-1.5 flex items-center">
                        <span class="mr-1">⚠️</span> {{ $message }}
                    </p> 
                @enderror
            </div>

            <div>
                <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-1.5">New Password *</label>
                <input type="password" 
                       id="new_password"
                       name="new_password" 
                       placeholder="••••••••" 
                       class="w-full px-4 py-2.5 border @error('new_password') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-gray-300 focus:ring-blue-500/20 focus:border-blue-500 @enderror rounded-lg outline-none focus:ring-2 transition-all text-gray-800 placeholder-gray-400" 
                       required>
                @error('new_password') 
                    <p class="text-xs text-red-500 font-medium mt-1.5 flex items-center">
                        <span class="mr-1">⚠️</span> {{ $message }}
                    </p> 
                @enderror
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm New Password *</label>
                <input type="password" 
                       id="new_password_confirmation"
                       name="new_password_confirmation" 
                       placeholder="••••••••" 
                       class="w-full px-4 py-2.5 border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 rounded-lg outline-none transition-all text-gray-800 placeholder-gray-400" 
                       required>
            </div>

            <div class="flex flex-col sm:flex-row-reverse gap-3 pt-4 border-t border-gray-100 mt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow-sm transition-colors text-sm w-full sm:w-auto text-center cursor-pointer">
                    Update Password
                </button>
                <a href="{{ route('cataloguer.dashboard') }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-medium px-5 py-2.5 rounded-lg transition-colors text-sm w-full sm:w-auto text-center block">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>
@endsection