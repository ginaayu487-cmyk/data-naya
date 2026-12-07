<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')
            ->orderBy('id', 'desc')
            ->get();

        $total = DB::table('mahasiswa')->count();

        return view('mahasiswa.index', compact('mahasiswa', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|max:20|unique:mahasiswa,nim',
            'nama' => 'required|max:100',
            'jurusan' => 'required|max:100',
        ]);

        DB::table('mahasiswa')->insert([
            'nim' => $data['nim'],
            'nama' => $data['nama'],
            'jurusan' => $data['jurusan'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/mahasiswa');
    }

    public function edit($id)
    {
        $mahasiswa = DB::table('mahasiswa')
            ->where('id', $id)
            ->first();

        abort_if(!$mahasiswa, 404);

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nim' => [
                'required',
                'max:20',
                Rule::unique('mahasiswa', 'nim')->ignore($id),
            ],
            'nama' => 'required|max:100',
            'jurusan' => 'required|max:100',
        ]);

        DB::table('mahasiswa')
            ->where('id', $id)
            ->update([
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'jurusan' => $data['jurusan'],
                'updated_at' => now(),
            ]);

        return redirect('/mahasiswa');
    }

    public function destroy($id)
    {
        DB::table('mahasiswa')
            ->where('id', $id)
            ->delete();

        return redirect('/mahasiswa');
    }
}