<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;

class MateriAdminController extends Controller
{
    private array $levelLabels = [
        1 => 'Level 1 – Pengenalan Dasar',
        2 => 'Level 2 – Input & Output',
        3 => 'Level 3 – Kontrol Alur',
        4 => 'Level 4 – Fungsi & Pointer',
        5 => 'Level 5 – OOP',
        6 => 'Level 6 – Proyek Akhir',
    ];

    public function index(Request $request)
    {
        $query = Materi::query()->orderBy('level')->orderBy('sub_bab');

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $materis = $query->paginate(20)->withQueryString();

        return view('admin.materi.index', [
            'materis'     => $materis,
            'levelLabels' => $this->levelLabels,
        ]);
    }

    public function create()
    {
        return view('admin.materi.create', ['levelLabels' => $this->levelLabels]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'level'      => 'required|integer|between:1,6',
            'sub_bab'    => 'required|integer|min:1|max:10',
            'judul'      => 'required|string|max:255',
            'konten_html'=> 'nullable|string',
            'video_url'  => 'nullable|url|max:500',
            'aktif'      => 'boolean',
        ]);

        $data['aktif'] = $request->boolean('aktif', true);

        // Cek duplikat
        if (Materi::where('level', $data['level'])->where('sub_bab', $data['sub_bab'])->exists()) {
            return back()->withInput()->withErrors([
                'sub_bab' => "Level {$data['level']} Sub-bab {$data['sub_bab']} sudah ada.",
            ]);
        }

        Materi::create($data);

        return redirect()->route('materi-cms.index')
            ->with('success', "Materi Level {$data['level']} Sub-bab {$data['sub_bab']} berhasil ditambahkan.");
    }

    public function edit(Materi $materiCm)
    {
        return view('admin.materi.edit', [
            'materi'      => $materiCm,
            'levelLabels' => $this->levelLabels,
        ]);
    }

    public function update(Request $request, Materi $materiCm)
    {
        $data = $request->validate([
            'judul'      => 'required|string|max:255',
            'konten_html'=> 'nullable|string',
            'video_url'  => 'nullable|url|max:500',
            'aktif'      => 'boolean',
        ]);

        $data['aktif'] = $request->boolean('aktif', true);
        $materiCm->update($data);

        return redirect()->route('materi-cms.index')
            ->with('success', "Materi berhasil diperbarui.");
    }

    public function destroy(Materi $materiCm)
    {
        $materiCm->delete();
        return redirect()->route('materi-cms.index')
            ->with('success', 'Materi berhasil dihapus.');
    }
}
