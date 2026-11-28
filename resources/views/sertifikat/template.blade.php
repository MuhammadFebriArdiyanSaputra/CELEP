<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    /* Landscape A4 — DomPDF compatible (table-based layout) */
    @page {
      size: A4 landscape;
      margin: 0;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DejaVu Sans', sans-serif;
      width: 297mm;
      height: 210mm;
      background: #fff;
      color: #111;
    }

    .cert-wrap {
      width: 297mm;
      height: 210mm;
      border: 12px solid #ffd700;
      position: relative;
      padding: 0;
      overflow: hidden;
    }

    /* Dekoratif sudut */
    .corner {
      position: absolute;
      width: 60px;
      height: 60px;
      border-color: #ffd700;
      border-style: solid;
    }
    .corner-tl { top: 8px; left: 8px;  border-width: 4px 0 0 4px; }
    .corner-tr { top: 8px; right: 8px; border-width: 4px 4px 0 0; }
    .corner-bl { bottom: 8px; left: 8px;  border-width: 0 0 4px 4px; }
    .corner-br { bottom: 8px; right: 8px; border-width: 0 4px 4px 0; }

    /* Layout tabel dua kolom */
    .cert-table {
      width: 100%;
      height: 210mm;
    }

    .col-left {
      width: 30%;
      background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
      text-align: center;
      vertical-align: middle;
      padding: 30px 20px;
    }

    .col-right {
      width: 70%;
      vertical-align: middle;
      padding: 30px 40px 20px;
      background: #fff;
    }

    .logo-text {
      font-size: 36px;
      font-weight: bold;
      color: #ffd700;
      letter-spacing: 3px;
    }
    .logo-sub {
      font-size: 11px;
      color: #ccc;
      margin-top: 4px;
      letter-spacing: 2px;
      text-transform: uppercase;
    }

    .cert-title {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 4px;
      color: #888;
      margin-bottom: 6px;
    }

    .cert-of {
      font-size: 32px;
      font-weight: bold;
      color: #1a1a2e;
      line-height: 1.1;
      margin-bottom: 4px;
    }

    .divider {
      width: 80px;
      height: 3px;
      background: #ffd700;
      margin: 14px 0;
    }

    .cert-body {
      font-size: 13px;
      color: #555;
      line-height: 1.6;
      margin-bottom: 16px;
    }

    .recipient-name {
      font-size: 28px;
      font-weight: bold;
      color: #1a1a2e;
      border-bottom: 2px solid #ffd700;
      padding-bottom: 4px;
      display: inline-block;
      margin: 8px 0 14px;
    }

    .course-title {
      font-size: 15px;
      font-weight: bold;
      color: #ffd700;
      background: #1a1a2e;
      padding: 4px 14px;
      border-radius: 4px;
      display: inline-block;
      margin-bottom: 16px;
    }

    .info-row {
      font-size: 12px;
      color: #666;
      margin-bottom: 4px;
    }
    .info-row strong { color: #111; }

    .footer-row {
      border-top: 1px solid #eee;
      padding-top: 10px;
      margin-top: 10px;
    }

    .serial-text {
      font-size: 10px;
      color: #aaa;
      font-family: monospace;
      letter-spacing: 1px;
    }

    /* QR di kiri bawah */
    .qr-wrap {
      margin-top: 20px;
      text-align: center;
    }
    .qr-label {
      font-size: 9px;
      color: #aaa;
      margin-top: 4px;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .nilai-badge {
      display: inline-block;
      background: #ffd700;
      color: #111;
      font-size: 22px;
      font-weight: bold;
      padding: 6px 20px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
<div class="cert-wrap">
  <!-- Sudut dekoratif -->
  <div class="corner corner-tl"></div>
  <div class="corner corner-tr"></div>
  <div class="corner corner-bl"></div>
  <div class="corner corner-br"></div>

  <table class="cert-table" cellpadding="0" cellspacing="0">
    <tr>
      <!-- Kolom kiri: dark panel -->
      <td class="col-left">
        <div class="logo-text">CELEP</div>
        <div class="logo-sub">C++ Learning Platform</div>

        <div class="qr-wrap">
          <img src="{{ $qrUrl }}" width="110" height="110" alt="QR Verifikasi">
          <div class="qr-label">Scan to verify</div>
        </div>

        <div style="margin-top:16px; font-size:10px; color:#888;">
          www.celep.id
        </div>
      </td>

      <!-- Kolom kanan: konten utama -->
      <td class="col-right">
        <div class="cert-title">Certificate of Completion</div>
        <div class="cert-of">SERTIFIKAT<br>PENYELESAIAN</div>
        <div class="divider"></div>

        <div class="cert-body">Diberikan dengan bangga kepada:</div>

        <div class="recipient-name">{{ $user->name }}</div>

        <div style="margin-bottom:10px;">
          <div class="cert-body">
            Telah berhasil menyelesaikan program belajar
          </div>
          <div class="course-title">Pemrograman C++ – 6 Level Kurikulum</div>
        </div>

        <div class="nilai-badge">Nilai: {{ $nilai }}</div>

        <div class="info-row">
          <strong>Tanggal Lulus:</strong> {{ $tanggal }}
        </div>

        <!-- Footer -->
        <div class="footer-row">
          <table width="100%">
            <tr>
              <td style="width:70%;">
                <div class="serial-text">Serial: {{ $serial }}</div>
                <div style="font-size:10px; color:#bbb; margin-top:2px;">
                  Verifikasi: celep.id/sertifikat/verify/{{ $serial }}
                </div>
              </td>
              <td style="width:30%; text-align:right; vertical-align:bottom;">
                <div style="font-size:11px; color:#888;">Tim CELEP</div>
                <div style="border-top:1px solid #ccc; width:80px; margin-left:auto; margin-top:20px;"></div>
                <div style="font-size:10px; color:#aaa;">Instruktur</div>
              </td>
            </tr>
          </table>
        </div>
      </td>
    </tr>
  </table>
</div>
</body>
</html>
