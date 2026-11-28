@extends('layouts.app')

@section('title', 'Verifikasi Sertifikat – CELEP')

@section('content')
<div class="container" style="padding-top: 4rem; padding-bottom: 4rem; max-width: 600px; margin: auto; text-align: center;">

    @if($valid)
    <div style="background: #0f172a; border: 2px solid #22c55e; border-radius: 12px; padding: 2rem;">
        <div style="font-size: 60px;">✅</div>
        <h2 style="color: #22c55e; margin: 1rem 0 0.5rem;">Sertifikat Valid</h2>
        <p style="color: #aaa; font-size: 14px; margin-bottom: 1.5rem;">Sertifikat ini dikeluarkan secara resmi oleh CELEP</p>

        <table style="width:100%; text-align:left; color:#ccc; font-size:14px; border-collapse:collapse;">
            <tr>
                <td style="padding: 8px 0; color:#888; width:40%;">Penerima</td>
                <td style="padding: 8px 0; font-weight:bold; color:#fff;">{{ $name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color:#888;">Nilai Ujian</td>
                <td style="padding: 8px 0;">
                    <span style="background:#ffd700; color:#111; font-weight:bold; padding:2px 12px; border-radius:4px;">
                        {{ $nilai }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color:#888;">Tanggal Lulus</td>
                <td style="padding: 8px 0; color:#fff;">{{ $tanggal }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color:#888;">No. Serial</td>
                <td style="padding: 8px 0; font-family:monospace; font-size:12px; color:#ffd700;">{{ $serial }}</td>
            </tr>
        </table>

        <div style="margin-top:1.5rem; padding-top:1rem; border-top:1px solid #333; font-size:12px; color:#555;">
            Dikeluarkan oleh CELEP – C++ Learning Platform | celep.id
        </div>
    </div>
    @else
    <div style="background: #0f172a; border: 2px solid #ef4444; border-radius: 12px; padding: 2rem;">
        <div style="font-size: 60px;">❌</div>
        <h2 style="color: #ef4444; margin: 1rem 0 0.5rem;">Sertifikat Tidak Ditemukan</h2>
        <p style="color: #aaa; margin-bottom: 0.5rem;">
            Serial <code style="color:#ffd700;">{{ $serial }}</code> tidak ditemukan dalam sistem kami.
        </p>
        <p style="color: #666; font-size: 13px;">
            Pastikan Anda memasukkan nomor serial dengan benar, atau hubungi support@celep.com
        </p>
    </div>
    @endif

    <div style="margin-top: 2rem;">
        <a href="{{ route('welcome') }}" class="btn-kuning">← Kembali ke Beranda</a>
    </div>
</div>
@endsection
