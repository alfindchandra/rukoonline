<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;

class DashboardController extends Controller
{
    public function __construct(Role $role)
    {
        $this->middleware('auth');
    }

    public function adminDashboard()
    {
        // Only admin can access this
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }

        return view('dashboard.admin', [
            'user' => Auth::user(),
            'title' => 'Dashboard Admin Pusat'
        ]);
    }

    public function rukoDashboard()
    {
        // Only ruko can access this
        if (!Auth::user()->isRuko()) {
            abort(403, 'Unauthorized access');
        }

        return view('dashboard.ruko', [
            'user' => Auth::user(),
            'title' => 'Dashboard Ruko'
        ]);
    }
}