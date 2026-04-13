<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Prodi;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        $prodi = Prodi::all();
        return view('admin.mahasiswa.index', compact('mahasiswa', 'prodi'));
    }

   public function create()
{
    $prodis = Prodi::all();
    return view('admin.mahasiswa.create', compact('prodis'));
}


    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama_mahasiswa' => 'required',
            'prodi_id' => 'required|exists:prodis,id',
            'alamat' => 'required',
            'email' => 'required|email|unique:mahasiswas,email',
            'no_telp' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan foto jika ada
        $fotoPath = $request->file('foto') ? $request->file('foto')->store('upload/foto', 'public') : null;

        Mahasiswa::create([
            'nim' => $request->nim,
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'prodi_id' => $request->prodi_id,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil Ditambahkan!');
    }

    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $prodis = Prodi::all(); // Mengambil semua data prodi
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }
    
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $id,
            'nama_mahasiswa' => 'required',
            'prodi_id' => 'required|exists:prodis,id',
            'alamat' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,' . $id,
            'no_telp' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update data mahasiswa tanpa foto terlebih dahulu
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'prodi_id' => $request->prodi_id,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
        ]);

        // Update foto jika ada file baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }

            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('upload/foto', 'public');
            $mahasiswa->update(['foto' => $fotoPath]);
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil Diperbarui!');
    }

    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        // Hapus foto jika ada
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil Dihapus!');
    }
}
