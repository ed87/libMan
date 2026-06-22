<?php
namespace App\Http\Controllers;

use App\Models\User; // Make sure your User database table has a 'role' column
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Run basic validation rules
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role'     => 'required|in:cataloguer,member,admin'
        ]);

        // 2. Locate user manually by username
        $user = User::where('username', $credentials['username'])->first();
/*         dd([
            'what_you_typed_in_form' => [
                'username' => $credentials['username'],
                'password' => $credentials['password'],
                'role'     => $credentials['role'],
            ],
            'what_laravel_found_in_db' => [
                'user_exists_in_db' => $user ? 'YES' : 'NO',
                'db_username'       => $user ? $user->username : 'N/A',
                'db_role'           => $user ? $user->role : 'N/A',
                'password_matches'  => $user ? (\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password) ? 'YES' : 'NO') : 'N/A',
            ]
        ]); */
        // 3. Authenticate and match credentials + cryptographic hashed password
        if ($user && Hash::check($credentials['password'], $user->password)) {
            
            // Critical: Ensure their database role field strictly matches the dropdown selection
            if ($user->role !== $credentials['role']) {
                return back()->withErrors([
                    'username' => 'The selected role does not match your account authorization privileges.',
                ])->withInput($request->only('username', 'role'));
            }

            // Authenticate user session
            Auth::login($user);
            $request->session()->regenerate();

            // 4. Redirect intelligently to matching dashboards depending on authorization tier
            return match($user->role) {
                'admin'  => redirect()->intended('/admin/admin_dashboard'),
                'cataloguer' => redirect()->intended('/cataloguer/dashboard'),
                'member'     => redirect()->intended('/member/dashboard'),
                default      => redirect('/'),
            };
        }

        // Return error if record is missing or passwords don't match
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('username', 'role'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        // Invalidate and flush the entire user session completely
        $request->session()->invalidate();
        // Regenerate the CSRF token for security stability
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

