<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // 2. Defensive handling: Convert to lowercase to prevent matching errors
        $role = strtolower($user->role);

        if ($role === 'admin') {
            return redirect()->route('admin.admin_dashboard');
        } 
        
        if ($role === 'cataloguer') {
            return redirect()->route('cataloguer.dashboard');
        }

        // 3. Fallback default for normal library members
        return redirect()->route('member.dashboard');
    }
}
