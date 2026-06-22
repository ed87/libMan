<?php

namespace App\Http\Controllers;

use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CataloguerController extends Controller
{
    public function showChangePasswordForm()
    {
        // Renders resources/views/cataloguer/change-password.blade.php
        return view('cataloguer.change_password');
    }

    /**
     * Processes the password update security logic
     */
    public function updatePassword(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'cataloguer_id' => 'required|exists:users,id', 
            'old_password'  => 'required|string',
            'new_password'  => 'required|string|min:8|confirmed', 
        ], [
            'cataloguer_id.exists' => 'No cataloguer record found with that ID.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);

        // 2. Fetch the specific cataloguer record by ID
        $cataloguer = User::findOrFail($request->cataloguer_id);

        // 3. Verify that the provided Old Password matches what's in the DB
        if (!Hash::check($request->old_password, $cataloguer->password)) {
            return redirect()->back()
                ->withErrors(['old_password' => 'The provided old password does not match our records.'])
                ->withInput();
        }

        // OPTIONAL BONUS: Prevent them from changing the password to the exact same one
        if (Hash::check($request->new_password, $cataloguer->password)) {
            return redirect()->back()
                ->withErrors(['new_password' => 'Your new password cannot be the same as your old password.'])
                ->withInput();
        }

        // 4. Update with the new hashed password and save
        $cataloguer->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->back()->with('success', "Password for Cataloguer ID #{$cataloguer->id} has been updated successfully!");
    }
}