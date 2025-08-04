<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\DesaProfile;
use App\Models\Statistic;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $statistik = Statistic::latest()->first();
        $jumlahBerita = Berita::count();
        $jumlahAdmin = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact('statistik', 'jumlahBerita', 'jumlahAdmin'));
    }

    public function profile()
    {
        $profile = DesaProfile::first();
        return view('admin.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $profile = DesaProfile::firstOrNew();

        $data = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'visi_misi' => 'required|string',
            'sejarah' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('public/logo');
            $data['logo'] = str_replace('public/', '', $logoPath);
        }

        $profile->fill($data);
        $profile->save();

        return redirect()->route('admin.profile')->with('success', 'Profil desa berhasil diperbarui');
    }

    public function statistik()
    {
        $statistik = Statistic::orderBy('tahun', 'desc')->get();
        return view('admin.statistik.index', compact('statistik'));
    }

    public function createStatistik()
    {
        return view('admin.statistik.create');
    }

    public function storeStatistik(Request $request)
    {
        $data = $request->validate([
            'jumlah_penduduk' => 'required|integer|min:1',
            'jumlah_kk' => 'required|integer|min:1',
            'jumlah_laki_laki' => 'required|integer|min:0',
            'jumlah_perempuan' => 'required|integer|min:0',
            'luas_wilayah' => 'required|integer|min:1',
            'jumlah_rt' => 'required|integer|min:1',
            'jumlah_rw' => 'required|integer|min:1',
            'tahun' => 'required|integer|digits:4|unique:statistics,tahun',
        ]);

        Statistic::create($data);

        return redirect()->route('admin.statistik')->with('success', 'Data statistik berhasil ditambahkan');
    }

    public function editStatistik(Statistic $statistik)
    {
        return view('admin.statistik.edit', compact('statistik'));
    }

    public function updateStatistik(Request $request, Statistic $statistik)
    {
        $data = $request->validate([
            'jumlah_penduduk' => 'required|integer|min:1',
            'jumlah_kk' => 'required|integer|min:1',
            'jumlah_laki_laki' => 'required|integer|min:0',
            'jumlah_perempuan' => 'required|integer|min:0',
            'luas_wilayah' => 'required|integer|min:1',
            'jumlah_rt' => 'required|integer|min:1',
            'jumlah_rw' => 'required|integer|min:1',
            'tahun' => 'required|integer|digits:4|unique:statistics,tahun,' . $statistik->id,
        ]);

        $statistik->update($data);

        return redirect()->route('admin.statistik')->with('success', 'Data statistik berhasil diperbarui');
    }

    public function destroyStatistik(Statistic $statistik)
    {
        $statistik->delete();
        return redirect()->route('admin.statistik')->with('success', 'Data statistik berhasil dihapus');
    }

    public function berita()
{
    $berita = Berita::with('user')
                ->latest()
                ->paginate(10);
                
    return view('admin.berita.index', compact('berita'));
}

    public function createBerita()
    {
        return view('admin.berita.create');
    }

    public function storeBerita(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean',
        ]);

        $data['user_id'] = auth()->id();
        $data['slug'] = str()->slug($data['judul']);
        $data['published_at'] = $data['is_published'] ? now() : null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('public/berita');
            $data['gambar'] = str_replace('public/', '', $gambarPath);
        }

        Berita::create($data);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil ditambahkan');
    }

    public function editBerita(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function updateBerita(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean',
        ]);

        $data['slug'] = str()->slug($data['judul']);
        
        if ($data['is_published'] && !$berita->is_published) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('public/berita');
            $data['gambar'] = str_replace('public/', '', $gambarPath);
            
            // Hapus gambar lama jika ada
            if ($berita->gambar) {
                \Storage::delete('public/' . $berita->gambar);
            }
        }

        $berita->update($data);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil diperbarui');
    }

    public function destroyBerita(Berita $berita)
    {
        if ($berita->gambar) {
            \Storage::delete('public/' . $berita->gambar);
        }
        
        $berita->delete();
        return redirect()->route('admin.berita')->with('success', 'Berita berhasil dihapus');
    }

    public function togglePublishBerita(Berita $berita)
    {
        $berita->update([
            'is_published' => !$berita->is_published,
            'published_at' => $berita->is_published ? null : now(),
        ]);

        return back()->with('success', 'Status publikasi berita berhasil diubah');
    }
}