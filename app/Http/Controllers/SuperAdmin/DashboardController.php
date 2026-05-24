<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;

/**
 * Controller: Dashboard Super Admin
 *
 * Menampilkan statistik global dari semua lembaga.
 */
class DashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $stats = [
            'total_institutions'  => Institution::count(),
            'active_institutions' => Institution::where('is_active', true)->count(),
            'total_users'         => User::count(),
            'total_students'      => Student::where('status', 'aktif')->count(),
            'total_revenue_month' => Payment::forDateRange(
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString()
            )->sum('amount_paid'),
        ];

        $institutions = Institution::withCount(['students' => fn($q) => $q->where('status', 'aktif')])
                                   ->orderBy('name')
                                   ->get();

        return view('super-admin.dashboard', compact('stats', 'institutions'));
    }
}
