<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use illuminate\Validation\Rule;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::all();
        return view('siswa.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' =>  'required',
            'nama' => 'required',
            'id_kelas' => 'required',
            'jenis_kelamin' => 'required', 
            'alamat' => 'required',
            'no_telp' => 'required',
        ]);

        Siswa::create([
            'nis'=> $request->nis,
            'nama'=> $request->nama,
            'id_kelas'=> $request->id_kelas,
            'jenis_kelamin'=> $request->jenis_kelamin,
            'alamat'=> $request->alamat,
            'no_telp'=> $request->no_telp,
            
        ]);

        return redirect()->route('siswa.index')->with('succes', 'siswa berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        {
        $request->validate([
            'nis' =>  'required',
            'nama' => 'required',
            'id_kelas' => 'required',
            'jenis_kelamin'=> 'required', 
            'alamat' => 'required',
            'no_telp' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'nis'=> $request->nis,
            'nama'=> $request->nama,
            'id_kelas'=> $request->id_kelas,
            'jenis_kelamin'=> $request->jenis_kelamin,
            'alamat'=> $request->alamat,
            'no_telp'=> $request->no_telp,
        ]);

        return redirect()->route('siswa.index')->with('success', 'id siswa berhasil diupdate');
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
    Siswa::findOrFail($id)->delete();
    return redirect('/siswa')->with('success', 'Data Siswa berhasil dihapus');

    }
}
