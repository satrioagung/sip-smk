<?php

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Controller: Log Aktivitas
 *
 * Menampilkan audit trail semua aksi dalam sistem.
 * Hanya dapat diakses oleh Admin Sekolah dan Super Admin.
 */
class ActivityLogController extends BaseAdminController
{
    public function index(Request $request): \Illuminate\View\View
    {
        $institutionId = $this->institutionId;

        $query = ActivityLog::with('user')
            ->when($institutionId, fn($q) => $q->forInstitution($institutionId))
            ->latest('created_at');

        // Filter pencarian deskripsi
        if ($search = $request->get('search')) {
            $query->where('description', 'ilike', "%{$search}%");
        }

        // Filter jenis aksi
        if ($action = $request->get('action')) {
            $query->where('action', $action);
        }

        // Filter pengguna
        if ($userId = $request->get('user_id')) {
            $query->where('user_id', $userId);
        }

        // Filter tanggal
        if ($tanggal = $request->get('tanggal')) {
            $query->whereDate('created_at', $tanggal);
        }

        $logs = $query->paginate(25)->withQueryString();

        // Daftar pengguna untuk dropdown filter
        $users = User::when($institutionId, fn($q) => $q->where('institution_id', $institutionId))
                     ->orderBy('name')
                     ->select('id', 'name')
                     ->get();

        return view('admin.activity-logs.index', compact('logs', 'users'));
    }
}
