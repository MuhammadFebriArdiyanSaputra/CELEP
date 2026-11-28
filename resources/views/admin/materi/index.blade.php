<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin CMS Materi – CELEP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #1a1a2e; padding-top: 20px; }
        .sidebar .brand { color: #ffd700; font-size: 1.3rem; font-weight: 700; padding: 10px 20px 20px; display: block; text-decoration: none; }
        .sidebar a { color: #ccc; display: block; padding: 10px 20px; text-decoration: none; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,215,0,0.1); color: #ffd700; }
        .main-content { padding: 30px; }
        .badge-aktif { background: #28a745; color: #fff; }
        .badge-nonaktif { background: #6c757d; color: #fff; }
        .level-badge { background: #ffd700; color: #111; font-weight: 700; border-radius: 4px; padding: 2px 8px; font-size: 12px; }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar p-0">
        <a class="brand" href="{{ route('admin.dashboard') }}">⚡ CELEP Admin</a>
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('materi-cms.index') }}" class="active">📚 CMS Materi</a>
        <a href="{{ route('questions.index') }}">❓ Soal Latihan</a>
        <a href="{{ route('ujian.index') }}">📝 Soal Ujian</a>
        <a href="{{ route('users.data_pengguna') }}">👥 Pengguna</a>
        <a href="{{ route('welcome') }}">🌐 Lihat Website</a>
        <form method="POST" action="{{ route('logout') }}" style="padding:10px 20px; margin-top:auto;">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-warning btn-block">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 style="color:#1a1a2e; font-weight:700;">📚 CMS Materi C++</h4>
            <a href="{{ route('materi-cms.create') }}" class="btn btn-warning btn-sm font-weight-bold">+ Tambah Materi</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <!-- Filter Level -->
        <form method="GET" class="form-inline mb-3">
            <label class="mr-2">Filter Level:</label>
            <select name="level" class="form-control form-control-sm mr-2">
                <option value="">Semua</option>
                @foreach($levelLabels as $lvl => $label)
                    <option value="{{ $lvl }}" @selected(request('level') == $lvl)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-secondary">Filter</button>
            @if(request('level'))
                <a href="{{ route('materi-cms.index') }}" class="btn btn-sm btn-outline-secondary ml-2">Reset</a>
            @endif
        </form>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background:#1a1a2e; color:#ffd700;">
                        <tr>
                            <th>Level</th>
                            <th>Sub-bab</th>
                            <th>Judul</th>
                            <th>Video</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materis as $m)
                        <tr>
                            <td><span class="level-badge">Level {{ $m->level }}</span></td>
                            <td class="text-center">{{ $m->sub_bab }}</td>
                            <td>{{ $m->judul }}</td>
                            <td>
                                @if($m->video_url)
                                    <a href="{{ $m->video_url }}" target="_blank" class="text-info">▶ Video</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $m->aktif ? 'badge-aktif' : 'badge-nonaktif' }}">
                                    {{ $m->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('materi-cms.edit', $m) }}" class="btn btn-xs btn-warning">Edit</a>
                                <form method="POST" action="{{ route('materi-cms.destroy', $m) }}" style="display:inline;" onsubmit="return confirm('Hapus materi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada materi. <a href="{{ route('materi-cms.create') }}">Tambah sekarang</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $materis->links() }}</div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
