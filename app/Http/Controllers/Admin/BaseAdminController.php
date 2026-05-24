<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Controller Dasar Admin
 *
 * Semua controller di area admin mewarisi controller ini.
 * Menyediakan properti dan method yang umum digunakan.
 */
abstract class BaseAdminController extends Controller
{
    /**
     * ID lembaga yang sedang aktif.
     */
    protected int $institutionId;

    /**
     * Lembaga yang sedang aktif.
     */
    protected ?\App\Models\Institution $institution;

    /**
     * Inisialisasi controller dengan data lembaga aktif.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->institution   = current_institution();
            $this->institutionId = current_institution_id() ?? 0;

            // Bagikan variabel ke semua view
            view()->share('institution', $this->institution);
            view()->share('institutionId', $this->institutionId);

            return $next($request);
        });
    }
}
