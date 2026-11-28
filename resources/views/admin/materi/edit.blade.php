<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Materi – CELEP Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #1a1a2e; padding-top: 20px; }
        .sidebar .brand { color: #ffd700; font-size: 1.3rem; font-weight: 700; padding: 10px 20px 20px; display: block; text-decoration: none; }
        .sidebar a { color: #ccc; display: block; padding: 10px 20px; text-decoration: none; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,215,0,0.1); color: #ffd700; }
        .main-content { padding: 30px; }
        .ql-editor { min-height: 350px; font-size: 15px; }
    </style>
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
</head>
<body>
<div class="container-fluid">
<div class="row">
    <div class="col-md-2 sidebar p-0">
        <a class="brand" href="{{ route('admin.dashboard') }}">⚡ CELEP Admin</a>
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('materi-cms.index') }}" class="active">📚 CMS Materi</a>
        <a href="{{ route('questions.index') }}">❓ Soal Latihan</a>
        <a href="{{ route('ujian.index') }}">📝 Soal Ujian</a>
        <a href="{{ route('users.data_pengguna') }}">👥 Pengguna</a>
        <form method="POST" action="{{ route('logout') }}" style="padding:10px 20px;">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-warning btn-block">Logout</button>
        </form>
    </div>

    <div class="col-md-10 main-content">
        <h4 class="mb-1" style="color:#1a1a2e; font-weight:700;">✏️ Edit Materi</h4>
        <p class="text-muted mb-4">Level {{ $materi->level }} – Sub-bab {{ $materi->sub_bab }}</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('materi-cms.update', $materi) }}">
                    @csrf @method('PUT')

                    <div class="form-row mb-2">
                        <div class="col-md-4">
                            <label class="font-weight-bold">Level</label>
                            <input class="form-control" disabled value="{{ $levelLabels[$materi->level] ?? 'Level '.$materi->level }}">
                        </div>
                        <div class="col-md-2">
                            <label class="font-weight-bold">Sub-bab</label>
                            <input class="form-control" disabled value="{{ $materi->sub_bab }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Judul Materi <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul', $materi->judul) }}" required>
                        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Video URL (YouTube embed, opsional)</label>
                        <input type="url" name="video_url" class="form-control @error('video_url') is-invalid @enderror"
                            value="{{ old('video_url', $materi->video_url) }}" placeholder="https://www.youtube.com/embed/...">
                        @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Konten Materi (HTML)</label>
                        <div id="quill-editor" style="background:#fff;">{!! old('konten_html', $materi->konten_html) !!}</div>
                        <input type="hidden" name="konten_html" id="konten_html">
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="aktif" name="aktif" value="1"
                                {{ $materi->aktif ? 'checked' : '' }}>
                            <label class="custom-control-label" for="aktif">Aktifkan materi</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning font-weight-bold mr-2">💾 Simpan Perubahan</button>
                    <a href="{{ route('materi-cms.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'code'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                ['blockquote', 'code-block'],
                ['link'],
                ['clean']
            ]
        },
    });

    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('konten_html').value = quill.root.innerHTML;
    });
</script>
</body>
</html>
