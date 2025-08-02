<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index()
    {
        $penduduk = Penduduk::paginate(10);
        return view('admin.statistik.index', compact('penduduk'));
    }
    
    public function create()
    {
        return view('admin.statistik.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:penduduk',
            'jenis_kelamin' => 'required',
            'umur' => 'required|numeric',
            'agama' => 'required',
            'pekerjaan' => 'required',
            'alamat' => 'required',
        ]);
        
        Penduduk::create($request->all());
        
        return redirect()->route('admin.statistik.index')
            ->with('success', 'Data penduduk berhasil ditambahkan');
    }
    
    public function edit(Penduduk $penduduk)
    {
        return view('admin.statistik.edit', compact('penduduk'));
    }
    
    public function update(Request $request, Penduduk $penduduk)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:penduduk,nik,'.$penduduk->id,
            'jenis_kelamin' => 'required',
            'umur' => 'required|numeric',
            'agama' => 'required',
            'pekerjaan' => 'required',
            'alamat' => 'required',
        ]);
        
        $penduduk->update($request->all());
        
        return redirect()->route('admin.statistik.index')
            ->with('success', 'Data penduduk berhasil diperbarui');
    }
    
    public function destroy(Penduduk $penduduk)
    {
        $penduduk->delete();
        
        return redirect()->route('admin.statistik.index')
            ->with('success', 'Data penduduk berhasil dihapus');
    }
}