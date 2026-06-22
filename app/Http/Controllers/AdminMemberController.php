<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['member', 'cataloguer', 'Member', 'Cataloguer']);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('member_id', 'LIKE', "%{$search}%")
                  ->orWhere('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%");
            });
        }

        $members = $query->get();

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'phone_number' => 'required|string|max:20',
            'role'         => 'required|in:cataloguer,member',
            'password'     => 'required|string|min:6'
        ]);

        $normalizedRole = strtolower($request->role);
        $prefix = $normalizedRole === 'cataloguer' ? 'CAT' : 'LIBMEM';

        $lastRecord = User::whereIn('role', [$normalizedRole, ucfirst($normalizedRole)])
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($lastRecord && $lastRecord->member_id) {
            $lastNumber = (int) str_replace($prefix, '', $lastRecord->member_id);
            $nextNumber = $lastNumber + 1;
        }

        $memberId = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        
        // FIX: Set the username to be their unique Member ID string (e.g., LIBMEM001)
        $username = $memberId;

        User::create([
            'member_id'    => $memberId,
            'full_name'    => $request->full_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'role'         => $normalizedRole,
            'username'     => $username,
            'password'     => Hash::make($request->password)
        ]);

        return redirect()->route('admin.members')->with('success', 'User registered successfully.');
    }

    public function edit($id)
    {
        $member = User::findOrFail($id);

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = User::findOrFail($id);

        $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $member->id,
            'phone_number' => 'required|string|max:20',
            'role'         => 'required|in:cataloguer,member',
            'password'     => 'nullable|string|min:6'
        ]);

        $normalizedRole = strtolower($request->role);

        $updateData = [
            'full_name'    => $request->full_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'role'         => $normalizedRole,
            // FIX: Retain their existing unique username instead of overwriting it with 'Member'
            'username'     => $member->username, 
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $member->update($updateData);
        
        return redirect()->route('admin.members')->with('success', "Account record for {$member->member_id} updated successfully!");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        //  Check if the user has any book with a status of 'borrowed'
        $hasUnreturnedBooks = Borrow::where('user_id', $user->id)
                                    ->where('status', 'borrowed')
                                    ->exists();

        // Block deletion if they still owe books
        if ($hasUnreturnedBooks) {
            return redirect()->back()->with('error', "Cannot delete {$user->full_name}. They still have unreturned books checked out!");
        }

        $user->delete();

        return redirect()->back()->with('success', 'Member and login credentials permanently deleted.');
    }
}