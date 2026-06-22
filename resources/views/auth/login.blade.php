<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ewket Birhan Library System - Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans">

    <div class="w-full max-w-2xl bg-white rounded-lg border border-gray-200 p-12 shadow-sm mx-4">
        
        <div class="flex flex-col items-center mb-8">
            <div class="w-20 h-20 border-2 border-blue-600 rounded-full flex items-center justify-center p-3 mb-4">
                <span class="text-3xl">📖</span>
            </div>
            <h1 class="text-3xl font-semibold text-blue-700 tracking-wide">Ewket Birhan Library System</h1>
            <p class="text-gray-500 mt-1 text-sm">Please sign in to continue</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-5 max-w-md mx-auto">
            @csrf

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-blue-500">
                    <i class="fa-regular fa-user"></i>
                </span>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required
                    class="w-full pl-10 pr-3 py-2.5 bg-white border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-gray-700">
            </div>

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-blue-500">
                    <i class="fa-solid fa-lock"></i>
                </span>
                <input type="password" id="password" name="password" placeholder="Password" required
                    class="w-full pl-10 pr-10 py-2.5 bg-white border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-gray-700">
                <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 flex items-center pr-3 text-blue-400 hover:text-blue-600">
                    <i id="eye-icon" class="fa-regular fa-eye"></i>
                </button>
            </div>

            <div class="space-y-1">
                <label class="block text-gray-800 font-medium text-base">Select Your Role</label>
                <select name="role" class="w-full px-3 py-2.5 bg-white border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-gray-700 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%20fill%3D%22none%22%20stroke%3D%22%232563eb%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:1.25rem] bg-[right_0.75rem_center] bg-no-repeat">
                    <option value="cataloguer" {{ old('role') == 'cataloguer' ? 'selected' : '' }}>Cataloguer</option>
                    <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>Member</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Librarian (Admin)</option>
                </select>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 rounded transition duration-200">
                    Sign in
                </button>
            </div>
        </form>

        <div class="mt-12 text-center text-xs text-gray-600 tracking-wide">
            © 2026.Ewket Birhan Library System.All rights reserved
        </div>

    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>