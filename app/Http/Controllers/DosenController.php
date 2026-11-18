<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = DB::table('dosens')->get();

        return view('dosen.index', compact('dosens'));
    }

    public function show($id)
    {
        $dosen = DB::table('dosens')->where('id', $id)->first();

        if (!$dosen) {
            abort(404, 'Data dosen tidak ditemukan.');
        }

        return view('dosen.show', compact('dosen'));
    }
}
