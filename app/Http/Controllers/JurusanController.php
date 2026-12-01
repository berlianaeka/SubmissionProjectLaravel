<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:jurusans,kode,' . $id,
            'nama' => 'required|string|max:100',
            'akreditasi' => 'required|in:Unggul,Akreditasi',
            'jenjang' => 'required|in:S1,S2,S3',
            'keterangan' => 'nullable|string',
        ]);

        $jurusan->update($validated);

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
