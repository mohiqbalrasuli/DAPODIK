<?php

namespace App\Http\Controllers;

use App\Models\Madrasah;
use App\Models\Pengajar;
use Illuminate\Http\Request;

class PengajarController extends Controller
{
    public function index()
    {
        $pengajar = Pengajar::with('madrasah')->get();
        return view('pengajar.DataPengajar', compact('pengajar'));
    }
    public function create()
    {
        $madrasahs = Madrasah::all();
        return view('pengajar.AddPengajar', compact('madrasahs'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengajar' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:10',
            'tanggal_lahir' => 'required|date',
            'madrasah_id' => 'required|exists:madrasahs,id',
        ]);

        Pengajar::create($request->all());

        return redirect('/pengajar')->with('success', 'Pengajar berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        $madrasahs = Madrasah::all();
        return view('pengajar.UpdatePengajar', compact('pengajar', 'madrasahs'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pengajar' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:10',
            'tanggal_lahir' => 'required|date',
            'madrasah_id' => 'required|exists:madrasahs,id',
        ]);

        $pengajar = Pengajar::findOrFail($id);
        $pengajar->update($request->all());

        return redirect('/pengajar')->with('success', 'Pengajar berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        $pengajar->delete();

        return redirect('/pengajar')->with('success', 'Pengajar berhasil dihapus.');
    }
}