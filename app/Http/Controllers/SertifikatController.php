<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SertifikatController extends Controller
{
    public function download()
    {
        $user = Auth::user();

        $hasilUjian = DB::table('hasil_ujian')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->first();

        if (!$hasilUjian || $hasilUjian->nilai < 80) {
            return redirect()->route('profile')
                ->with('error', 'Kamu belum memenuhi syarat untuk mendapatkan sertifikat (nilai minimal 80).');
        }

        $serial    = $hasilUjian->serial_number ?? 'CELEP-' . date('Y') . '-' . $user->id . '-XXXX';
        $verifyUrl = url('/sertifikat/verify/' . $serial);

        $pdf = Pdf::loadView('sertifikat.template', [
            'user'      => $user,
            'nilai'     => $hasilUjian->nilai,
            'tanggal'   => \Carbon\Carbon::parse($hasilUjian->created_at)->translatedFormat('d F Y'),
            'serial'    => $serial,
            'verifyUrl' => $verifyUrl,
            'qrUrl'     => 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . urlencode($verifyUrl),
        ])->setPaper('A4', 'landscape');

        return $pdf->download('Sertifikat-CELEP-' . $user->name . '.pdf');
    }

    public function verify($serial)
    {
        $hasilUjian = DB::table('hasil_ujian')
            ->where('serial_number', $serial)
            ->first();

        if (!$hasilUjian) {
            return view('sertifikat.verify', [
                'valid'  => false,
                'serial' => $serial,
            ]);
        }

        $user = DB::table('users')->find($hasilUjian->user_id);

        return view('sertifikat.verify', [
            'valid'   => true,
            'serial'  => $serial,
            'name'    => $user->name ?? '-',
            'nilai'   => $hasilUjian->nilai,
            'tanggal' => \Carbon\Carbon::parse($hasilUjian->created_at)->translatedFormat('d F Y'),
        ]);
    }
}
