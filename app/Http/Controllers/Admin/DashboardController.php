<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin beserta metrik ringkasan
     */
    public function index(): View
    {
        $stats = [
            'total_portfolios'     => Portfolio::count(),
            'published_portfolios' => Portfolio::where('status', 'published')->count(),
            'total_services'       => Service::count(),
            'total_categories'     => Category::count(),
            'unread_inquiries'     => Inquiry::where('is_read', false)->count(),
        ];

        // Ambil 5 pesan masuk terbaru untuk dipantau langsung di Dashboard
        $recentInquiries = Inquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }

    /**
     * Menampilkan halaman profil admin & form ganti password
     */
    public function editProfile(): View
    {
        return view('admin.profile');
    }

    /**
     * Memproses pembaruan kata sandi administrator
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'new_password.required'     => 'Kata sandi baru wajib diisi.',
            'new_password.min'          => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed'    => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi lama yang Anda masukkan salah.',
            ]);
        }

        auth()->user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui!');
    }
}