<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Penting: Import class Auth

class AdminController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin.
     */
    public function dashboard()
    {
        $user = Auth::user();
        return view('admin.dashboardAdmin', ['user' => $user]);
    }
}