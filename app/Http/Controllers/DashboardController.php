<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Aircraft;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk fungsi raw query (COUNT, MONTH)

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = [];

        if ($user->role == 'admin') {
            // === LOGIKA LAMA (CARD STATS) ===
            $data['totalUsers'] = User::count();
            $data['totalAircrafts'] = Aircraft::count();
            $data['totalTransactions'] = Transaction::count();
            $data['recentUsers'] = User::latest()->take(5)->get();

            // === LOGIKA BARU (UNTUK CHART.JS) ===

            // 1. Data untuk Doughnut Chart (Role Distribution)
            $roles = User::select('role', DB::raw('count(*) as total'))
                         ->groupBy('role')
                         ->pluck('total', 'role')
                         ->toArray();

            // Urutan array harus konsisten: [Admin, Seller, Buyer]
            // Jika kosong, default ke 0
            $data['roleData'] = [
                $roles['admin'] ?? 0,
                $roles['seller'] ?? 0,
                $roles['buyer'] ?? 0
            ];

            // 2. Data untuk Bar Chart (User Baru per Bulan di Tahun Ini)
            $usersPerMonth = User::select(
                                DB::raw('MONTH(created_at) as month'),
                                DB::raw('COUNT(*) as total')
                            )
                            ->whereYear('created_at', date('Y'))
                            ->groupBy('month')
                            ->orderBy('month')
                            ->pluck('total', 'month')
                            ->toArray();

            // Siapkan array kosong [0, 0, 0, ...] untuk 12 bulan
            $monthlyCounts = array_fill(0, 12, 0);

            // Isi array dengan data database
            // Index array 0 = Januari, maka $month - 1
            foreach ($usersPerMonth as $month => $total) {
                $monthlyCounts[$month - 1] = $total;
            }

            $data['monthlyCounts'] = $monthlyCounts;
        }
        elseif ($user->role == 'seller') {
            // === LOGIKA SELLER (Sesuai punya kamu) ===
            $data['myAircraftsCount'] = Aircraft::where('seller_id', $user->id)->count();

            // Asumsi relasi transaction ke aircraft sudah benar
            $data['myInquiriesCount'] = Transaction::whereHas('aircraft', function($query) use ($user) {
                $query->where('seller_id', $user->id);
            })->count();
        }

        return view('dashboard', $data);
    }
}
