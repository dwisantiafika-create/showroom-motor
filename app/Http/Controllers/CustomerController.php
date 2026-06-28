<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Admin should not be on customer dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $inquiries = Inquiry::with('motorcycle')
            ->where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        $transactions = \App\Models\Transaction::with('motorcycle')
            ->where('user_id', $user->id)
            ->orWhere('customer_email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        // Stats
        $totalInquiries = $inquiries->count();
        $pending = $inquiries->where('status', 'pending')->count();
        $contacted = $inquiries->where('status', 'contacted')->count();
        $completed = $inquiries->where('status', 'completed')->count();

        return view('customer.dashboard', compact(
            'user', 'inquiries', 'transactions', 'totalInquiries', 'pending', 'contacted', 'completed'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()->route('customer.profile')
            ->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama yang Anda masukkan salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.profile')
            ->with('success', 'Password Anda berhasil diubah!');
    }
}
