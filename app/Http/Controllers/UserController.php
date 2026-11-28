<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\LatihanScore;
use App\Models\User;
use App\Models\HasilUjian;
use App\Models\Transaction;

class UserController extends Controller
{
    /**
     * Tampilkan Profil Pengguna
     */
    public function profile()
    {
        $user = Auth::user();

        $riwayatSkor = LatihanScore::where('user_id', $user->id)
                    ->orderByDesc('created_at')
                    ->get();

        $riwayatUjian = HasilUjian::where('user_id', $user->id)
                        ->orderByDesc('created_at')
                        ->get();

        $attemptUjian = $riwayatUjian->count();
        $nilaiUASterakhir = $riwayatUjian->first()?->nilai;
        $nilaiUASTertinggi = $riwayatUjian->max('nilai') ?? 0;
        $lulusSertifikat = $riwayatUjian->where('nilai', '>=', 80)->count() > 0;
        $sertifikatSerial = $riwayatUjian->where('nilai', '>=', 80)->first()?->serial_number;

        // Statistik Progres Belajar
        $totalMateri = 22; // 4 + 5 + 3 + 4 + 5 + 1
        $totalMateriRead = DB::table('materi_read')->where('user_id', $user->id)->count();
        $progressPersen = min(100, round(($totalMateriRead / $totalMateri) * 100));
        $rataRataSkor = $riwayatSkor->avg('skor') ? round($riwayatSkor->avg('skor')) : 0;

        // Riwayat Transaksi Midtrans
        $transactions = Transaction::where('user_id', $user->id)
                        ->orderByDesc('created_at')
                        ->get();

        return view('pages.profile', compact(
            'user',
            'riwayatSkor',
            'riwayatUjian',
            'attemptUjian',
            'nilaiUASterakhir',
            'nilaiUASTertinggi',
            'lulusSertifikat',
            'sertifikatSerial',
            'totalMateriRead',
            'totalMateri',
            'progressPersen',
            'rataRataSkor',
            'transactions'
        ));
    }

    /**
     * Alias edit profile
     */
    public function edit()
    {
        return $this->profile();
    }

    /**
     * Update data profil pengguna
     */
    public function update(Request $request)
    {
        $request->validate([
            'first_name'   => 'nullable|string|max:255',
            'last_name'    => 'nullable|string|max:255',
            'mobile_phone' => 'nullable|string|max:20',
            'email'        => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'birth_date'   => 'nullable|date',
        ]);

        $user = Auth::user();
        $user->update($request->only('first_name', 'last_name', 'mobile_phone', 'email', 'birth_date'));

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Delegasi ke AdminController jika masih ada rute lama yang merujuk kemari
     */
    public function data_pengguna()
    {
        return app(AdminController::class)->users();
    }

    public function index()
    {
        return $this->data_pengguna();
    }
}
