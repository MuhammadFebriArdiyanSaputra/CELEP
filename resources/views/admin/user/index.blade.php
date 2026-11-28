<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Pengguna - CELEP</title>
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />
    <link
        rel="stylesheet"
        href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
    />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <style>
        :root {
            --bg-dark: #0f0f0f;
            --sidebar-dark: #1b1b1b;
            --text-yellow: #ffcc00;
            --table-header: #ffcc00;
            --table-row-even: #1a1a2e;
            --table-row-hover: #2a2a3e;
        }

        body {
            background-color: var(--bg-dark);
            color: white;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styles */
        .sidebar {
            background-color: var(--sidebar-dark);
            height: 100vh;
            width: 220px;
            position: fixed;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.5);
        }

        .sidebar h4 {
            color: var(--text-yellow);
            font-weight: bold;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #333;
        }

        .sidebar a {
            color: var(--text-yellow);
            display: block;
            padding: 10px 15px;
            margin: 5px 0;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #333;
            transform: translateX(5px);
        }

        /* Content Area */
        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .content h3 {
            color: var(--text-yellow);
            font-weight: bold;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 1px solid #333;
        }

        /* Table Styles */
        .table {
            background-color: var(--bg-dark);
            border: 1px solid #333;
        }

        .table thead th {
            background-color: var(--table-header);
            color: #000;
            font-weight: bold;
            border-bottom: 2px solid #333;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:nth-child(even) {
            background-color: var(--table-row-even);
        }

        .table tbody tr:hover {
            background-color: var(--table-row-hover);
        }

        .table td,
        .table th {
            padding: 12px 15px;
            vertical-align: middle;
            border-top: 1px solid #333;
        }

        /* Ubah warna teks data user di tbody menjadi putih */
        .table tbody tr td {
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('img/celep1 1.png') }}" alt="Logo CELEP" style="width: 24px; height: 24px;">
            <h4 class="m-0 ml-2">CELEP</h4>
        </div>
        <a href="{{ route('admin.dashboard') }}"
            ><i class="fas fa-tachometer-alt"></i> Dashboard</a
        >
        <a href="{{ route('materi-cms.index') }}"
            ><i class="fas fa-book-open"></i> Kelola Materi</a
        >
        <a href="{{ route('questions.index') }}"
            ><i class="fas fa-pen-alt"></i> Kelola Latihan</a
        >
        <a href="{{ route('ujian.index') }}"
            ><i class="fas fa-clipboard-list"></i> Kelola Ujian Akhir</a
        >
        <a href="{{ route('users.data_pengguna') }}"
            ><i class="fas fa-users"></i> Data Pengguna</a
        >
        <a href="{{ route('welcome') }}"
            ><i class="fas fa-globe"></i> Lihat Website</a
        >
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" style="background: none; border: none; color: var(--text-yellow); padding: 10px 15px; display: block; width: 100%; text-align: left; cursor: pointer;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>

    <div class="content">
        <h3>Data Pengguna Terdaftar</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Role</th>
                        <th>Status Member</th>
                        <th>Terdaftar Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->first_name ? $user->first_name . ' ' . $user->last_name : $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->mobile_phone ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-danger' : 'badge-secondary' }}">
                                {{ strtoupper($user->role ?? 'USER') }}
                            </span>
                        </td>
                        <td>
                            @if($user->isPremium)
                                <span class="badge badge-warning text-dark font-weight-bold">⭐ PREMIUM</span>
                            @else
                                <span class="badge badge-dark text-white border border-secondary">GRATIS</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</body>
</html>
