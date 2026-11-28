<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Question;
use App\Models\UjianAkhir;
use App\Models\Materi;

class AdminController extends Controller
{
    /**
     * Dashboard Admin dengan statistik lengkap
     */
    public function dashboard()
    {
        $jumlahPengguna = User::count();
        $jumlahPremium  = User::where('isPremium', true)->count();
        $jumlahLatihan  = Question::count();
        $jumlahUjian    = UjianAkhir::count();
        $jumlahMateri   = Materi::count();

        return view('admin.dashboard', compact(
            'jumlahPengguna',
            'jumlahPremium',
            'jumlahLatihan',
            'jumlahUjian',
            'jumlahMateri'
        ));
    }

    /**
     * Alias default route /admin
     */
    public function index()
    {
        return $this->dashboard();
    }

    /**
     * Kelola Data Pengguna untuk Admin
     */
    public function users()
    {
        $users = User::latest()->get();
        return view('admin.user.index', compact('users'));
    }
}
