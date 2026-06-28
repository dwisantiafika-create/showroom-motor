<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $rules = [
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:50',
            'motorcycle_id'=> 'required|exists:motorcycles,id',
            'type'         => 'required|in:purchase,test-ride,loan,transfer',
            'message'      => 'nullable|string',
        ];

        // Test ride wajib pilih tanggal
        if ($request->input('type') === 'test-ride') {
            $rules['preferred_date'] = 'required|date|after_or_equal:today';
        } else {
            $rules['preferred_date'] = 'nullable|date';
        }

        $validated = $request->validate($rules);

        Inquiry::create($validated);

        // Pesan sukses sesuai jenis pengajuan
        $successMessage = match($validated['type']) {
            'test-ride' => '🏍️ Booking Test Ride berhasil! Cek status di dashboard Anda.',
            'purchase'  => '🛍️ Pemesanan berhasil dikirim! Cek status di dashboard Anda.',
            'transfer'  => '🔄 Pengajuan Transfer berhasil! Tim kami akan mengirim info rekening segera.',
            'loan'      => '🏦 Pengajuan Kredit berhasil! Konsultan kami akan segera menghubungi Anda.',
            default     => '✅ Pengajuan berhasil dikirim! Tim kami akan segera menghubungi Anda.',
        };

        // Jika sudah login → langsung ke dashboard supaya pelanggan
        // bisa langsung melihat pesanannya
        if (Auth::check()) {
            return redirect()->route('customer.dashboard')
                ->with('booking_success', $successMessage);
        }

        // Belum login → kembali ke halaman sebelumnya
        return redirect()->back()->with('booking_success', $successMessage);
    }
}
