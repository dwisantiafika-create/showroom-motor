<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Motorcycle;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class AdminController extends Controller
{
    // ==========================================
    // DASHBOARD OVERVIEW
    // ==========================================
    public function dashboard()
    {
        $totalMotorcycles = Motorcycle::count();
        $totalInquiries = Inquiry::count();
        $testRides = Inquiry::where('type', 'test-ride')->count();
        $purchases = Inquiry::where('type', 'purchase')->count();
        $loans = Inquiry::where('type', 'loan')->count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::where('status', 'completed')->sum('selling_price');

        // Booking stats
        $pendingBookings = Inquiry::where('status', 'pending')->count();
        $contactedBookings = Inquiry::where('status', 'contacted')->count();
        $completedBookings = Inquiry::where('status', 'completed')->count();

        // Transaction stats
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        $completedTransactions = Transaction::where('status', 'completed')->count();

        // Recent bookings (5 terbaru)
        $recentBookings = Inquiry::with('motorcycle')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent transactions (5 terbaru)
        $recentTransactions = Transaction::with('motorcycle')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Monthly revenue for chart (6 bulan terakhir)
        $monthlyRevenue = Transaction::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('STRFTIME("%Y-%m", created_at) as month, SUM(selling_price) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalMotorcycles', 'totalInquiries', 'testRides', 'purchases', 'loans', 'totalTransactions', 'totalRevenue',
            'pendingBookings', 'contactedBookings', 'completedBookings',
            'pendingTransactions', 'completedTransactions',
            'recentBookings', 'recentTransactions', 'monthlyRevenue'
        ));
    }

    // ==========================================
    // KELOLA DATA MOTOR (CRUD)
    // ==========================================
    public function motors()
    {
        $motorcycles = Motorcycle::orderBy('brand')->orderBy('model')->get();
        return view('admin.motors.index', compact('motorcycles'));
    }

    public function createMotor()
    {
        return view('admin.motors.create');
    }

    public function storeMotor(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'engine_cc' => 'required|integer|min:0',
            'transmission' => 'required|string|max:100',
            'power' => 'required|string|max:100',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured');

        Motorcycle::create($validated);

        return redirect()->route('admin.motors')->with('success', 'Motor berhasil ditambahkan ke katalog!');
    }

    public function editMotor($id)
    {
        $motorcycle = Motorcycle::findOrFail($id);
        return view('admin.motors.edit', compact('motorcycle'));
    }

    public function updateMotor(Request $request, $id)
    {
        $motorcycle = Motorcycle::findOrFail($id);

        $validated = $request->validate([
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'engine_cc' => 'required|integer|min:0',
            'transmission' => 'required|string|max:100',
            'power' => 'required|string|max:100',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured');

        $motorcycle->update($validated);

        return redirect()->route('admin.motors')->with('success', 'Data motor "' . $motorcycle->brand . ' ' . $motorcycle->model . '" berhasil diperbarui!');
    }

    public function destroyMotor($id)
    {
        $motorcycle = Motorcycle::findOrFail($id);
        $name = $motorcycle->brand . ' ' . $motorcycle->model;
        $motorcycle->delete();

        return redirect()->route('admin.motors')->with('success', 'Motor "' . $name . '" berhasil dihapus dari katalog.');
    }

    // ==========================================
    // KELOLA BOOKING / PENGAJUAN PELANGGAN
    // ==========================================
    public function bookings(Request $request)
    {
        $query = Inquiry::with('motorcycle');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search by name/email/phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->orderBy('created_at', 'desc')->get();

        // Stats
        $totalBookings = Inquiry::count();
        $pending = Inquiry::where('status', 'pending')->count();
        $contacted = Inquiry::where('status', 'contacted')->count();
        $completed = Inquiry::where('status', 'completed')->count();

        return view('admin.bookings.index', compact(
            'inquiries', 'totalBookings', 'pending', 'contacted', 'completed'
        ));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $inquiry = Inquiry::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,contacted,completed,cancelled'
        ]);

        $inquiry->update([
            'status' => $request->input('status')
        ]);

        return redirect()->back()->with('success', 'Status booking "' . $inquiry->name . '" berhasil diperbarui menjadi ' . ucfirst($request->status) . '!');
    }

    // ==========================================
    // KELOLA TRANSAKSI
    // ==========================================
    public function transactions(Request $request)
    {
        $query = Transaction::with('motorcycle');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $totalRevenue = Transaction::where('status', 'completed')->sum('selling_price');
        $totalPending = Transaction::where('status', 'pending')->count();
        $totalCompleted = Transaction::where('status', 'completed')->count();

        return view('admin.transactions.index', compact(
            'transactions', 'totalRevenue', 'totalPending', 'totalCompleted'
        ));
    }

    public function createTransaction()
    {
        $motorcycles = Motorcycle::orderBy('brand')->orderBy('model')->get();
        $completedBookings = Inquiry::with('motorcycle')
            ->where('status', 'completed')
            ->orWhere('status', 'contacted')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.transactions.create', compact('motorcycles', 'completedBookings'));
    }

    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'motorcycle_id' => 'required|exists:motorcycles,id',
            'inquiry_id' => 'nullable|exists:inquiries,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:50',
            'payment_method' => 'required|in:cash,credit,transfer',
            'selling_price' => 'required|integer|min:0',
            'down_payment' => 'nullable|integer|min:0',
            'installment_months' => 'nullable|integer|min:0|max:60',
            'notes' => 'nullable|string',
        ]);

        $validated['invoice_number'] = Transaction::generateInvoice();
        $validated['down_payment'] = $validated['down_payment'] ?? 0;
        $validated['installment_months'] = $validated['installment_months'] ?? 0;
        $validated['status'] = 'pending';

        // Link to user if exists
        $user = \App\Models\User::where('email', $validated['customer_email'])->first();
        if ($user) {
            $validated['user_id'] = $user->id;
        }

        // Set Midtrans Config
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        $transaction = Transaction::create($validated);

        // Generate Snap Token
        $params = array(
            'transaction_details' => array(
                'order_id' => $transaction->invoice_number,
                'gross_amount' => $transaction->selling_price,
            ),
            'customer_details' => array(
                'first_name' => $transaction->customer_name,
                'email' => $transaction->customer_email,
                'phone' => $transaction->customer_phone,
            ),
        );

        try {
            $snapToken = Snap::getSnapToken($params);
            $transaction->snap_token = $snapToken;
            $transaction->save();
            $successMsg = 'Transaksi berhasil dibuat! Invoice: ' . $validated['invoice_number'] . '. Snap Token Midtrans berhasil digenerate.';
        } catch (\Exception $e) {
            // Fallback: simpan demo token agar halaman payment tetap bisa diakses
            $transaction->snap_token = 'DEMO-' . strtoupper(substr(md5($transaction->invoice_number . time()), 0, 16));
            $transaction->save();
            $successMsg = 'Transaksi berhasil dibuat! Invoice: ' . $validated['invoice_number'] . '. (Mode Simulasi: ' . $e->getMessage() . ')';
        }

        return redirect()->route('admin.transactions')->with('success', $successMsg);
    }

    public function updateTransactionStatus(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $transaction->update([
            'status' => $request->input('status')
        ]);

        return redirect()->back()->with('success', 'Status transaksi ' . $transaction->invoice_number . ' berhasil diperbarui!');
    }

    // ==========================================
    // LAPORAN PENJUALAN
    // ==========================================
    public function reports(Request $request)
    {
        $period = $request->get('period', 'monthly');

        // All completed transactions
        $completedTransactions = Transaction::with('motorcycle')
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue = $completedTransactions->sum('selling_price');
        $totalSales = $completedTransactions->count();
        $avgTransaction = $totalSales > 0 ? round($totalRevenue / $totalSales) : 0;

        // Revenue by payment method
        $revenueByPayment = Transaction::where('status', 'completed')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(selling_price) as total')
            ->groupBy('payment_method')
            ->get();

        // Top-selling motorcycles
        $topMotorcycles = Transaction::where('status', 'completed')
            ->selectRaw('motorcycle_id, COUNT(*) as sold_count, SUM(selling_price) as total_revenue')
            ->groupBy('motorcycle_id')
            ->orderByDesc('sold_count')
            ->take(5)
            ->with('motorcycle')
            ->get();

        // Monthly revenue chart
        $monthlyRevenue = Transaction::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->selectRaw('STRFTIME("%Y-%m", created_at) as month, SUM(selling_price) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Revenue by brand
        $revenueByBrand = Transaction::where('transactions.status', 'completed')
            ->join('motorcycles', 'transactions.motorcycle_id', '=', 'motorcycles.id')
            ->selectRaw('motorcycles.brand, COUNT(*) as count, SUM(transactions.selling_price) as total')
            ->groupBy('motorcycles.brand')
            ->orderByDesc('total')
            ->get();

        return view('admin.reports.index', compact(
            'completedTransactions', 'totalRevenue', 'totalSales', 'avgTransaction',
            'revenueByPayment', 'topMotorcycles', 'monthlyRevenue', 'revenueByBrand'
        ));
    }

    // ==========================================
    // PROFIL ADMIN
    // ==========================================
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Profil admin berhasil diperbarui!');
    }
}
