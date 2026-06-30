<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Motorcycle;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    // ==========================================
    // DASHBOARD MONITORING
    // ==========================================
    public function dashboard()
    {
        // Statistik pengguna
        $totalUsers     = User::count();
        $totalAdmins    = User::where('role', 'admin')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        // Statistik bisnis
        $totalMotorcycles = Motorcycle::count();
        $featuredMotors   = Motorcycle::where('is_featured', true)->count();

        $totalInquiries   = Inquiry::count();
        $pendingInquiries = Inquiry::where('status', 'pending')->count();

        $totalTransactions     = Transaction::count();
        $completedTransactions = Transaction::where('status', 'completed')->count();
        $pendingTransactions   = Transaction::where('status', 'pending')->count();
        $totalRevenue          = Transaction::where('status', 'completed')->sum('selling_price');

        // Rata-rata nilai transaksi
        $avgTransaction = $completedTransactions > 0
            ? round($totalRevenue / $completedTransactions)
            : 0;

        // Revenue 6 bulan terakhir
        $monthlyRevenue = Transaction::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('STRFTIME("%Y-%m", created_at) as month, SUM(selling_price) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top 5 motor terlaris
        $topMotorcycles = Transaction::where('status', 'completed')
            ->selectRaw('motorcycle_id, COUNT(*) as sold_count, SUM(selling_price) as total_revenue')
            ->groupBy('motorcycle_id')
            ->orderByDesc('sold_count')
            ->take(5)
            ->with('motorcycle')
            ->get();

        // Daftar admin aktif
        $admins = User::where('role', 'admin')
            ->withCount(['transactions as transaction_count'])
            ->orderBy('name')
            ->get();

        // Transaksi terbaru (7)
        $recentTransactions = Transaction::with('motorcycle')
            ->orderBy('created_at', 'desc')
            ->take(7)
            ->get();

        // Revenue by payment method
        $revenueByPayment = Transaction::where('status', 'completed')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(selling_price) as total')
            ->groupBy('payment_method')
            ->get();

        return view('superadmin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalCustomers',
            'totalMotorcycles', 'featuredMotors',
            'totalInquiries', 'pendingInquiries',
            'totalTransactions', 'completedTransactions', 'pendingTransactions',
            'totalRevenue', 'avgTransaction',
            'monthlyRevenue', 'topMotorcycles',
            'admins', 'recentTransactions', 'revenueByPayment'
        ));
    }

    // ==========================================
    // KELOLA USER & ADMIN
    // ==========================================
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('role')->orderBy('name')->paginate(15);

        $totalUsers     = User::count();
        $totalAdmins    = User::where('role', 'admin')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();

        return view('superadmin.users.index', compact(
            'users', 'totalUsers', 'totalAdmins', 'totalCustomers', 'totalSuperAdmins'
        ));
    }

    public function createAdmin()
    {
        return view('superadmin.users.create');
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users',
            'phone'    => 'nullable|string|max:50',
            'address'  => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,super_admin',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'address'  => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        return redirect()->route('superadmin.users')
            ->with('success', 'Akun "' . $validated['name'] . '" berhasil dibuat dengan role ' . ucfirst(str_replace('_', ' ', $validated['role'])) . '!');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);

        // Super admin tidak boleh edit sesama super admin (kecuali dirinya sendiri)
        if ($user->role === 'super_admin' && $user->id !== auth()->id()) {
            abort(403, 'Tidak dapat mengedit akun Super Admin lain.');
        }

        return view('superadmin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'super_admin' && $user->id !== auth()->id()) {
            abort(403, 'Tidak dapat mengedit akun Super Admin lain.');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:50',
            'address'  => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
            'role'     => 'required|in:admin,super_admin,customer',
        ]);

        $user->name    = $validated['name'];
        $user->email   = $validated['email'];
        $user->phone   = $validated['phone'] ?? null;
        $user->address = $validated['address'] ?? null;
        $user->role    = $validated['role'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('superadmin.users')
            ->with('success', 'Akun "' . $user->name . '" berhasil diperbarui!');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Proteksi: tidak boleh hapus diri sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        // Proteksi: tidak boleh hapus super admin lain
        if ($user->role === 'super_admin') {
            return back()->with('error', 'Tidak dapat menghapus akun Super Admin!');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('superadmin.users')
            ->with('success', 'Akun "' . $name . '" berhasil dihapus.');
    }

    // ==========================================
    // PROFIL SUPER ADMIN
    // ==========================================
    public function profile()
    {
        $user = auth()->user();
        return view('superadmin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:50',
            'address'  => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name    = $request->name;
        $user->email   = $request->email;
        $user->phone   = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('superadmin.profile')
            ->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
