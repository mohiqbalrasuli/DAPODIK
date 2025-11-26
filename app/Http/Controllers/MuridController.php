<?php

namespace App\Http\Controllers;

use App\Models\Madrasah;
use App\Models\Murid;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    public function index()
    {
        $murid = Murid::with('madrasah')->get();
        return view('murid.DataMurid',compact('murid'));
    }
    public function create()
    {
        $madrasahs = Madrasah::all();
        return view('murid.AddMurid',compact('madrasahs'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_murid' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:10',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required|string|max:20',
            'madrasah_id' => 'required|exists:madrasahs,id',
        ]);

        Murid::create($request->all());


        return redirect('/murid')->with('success', 'Murid berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $murid = Murid::findOrFail($id);
        $madrasahs = Madrasah::all();
        return view('murid.UpdateMurid', compact('murid', 'madrasahs'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_murid' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:10',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required|string|max:20',
            'madrasah_id' => 'required|exists:madrasahs,id',
        ]);

        $pengajar = Murid::findOrFail($id);
        $pengajar->update($request->all());

        return redirect('/murid')->with('success', 'Murid berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $murid = Murid::findOrFail($id);
        $murid->delete();

        return redirect('/murid')->with('success', 'Pengajar berhasil dihapus.');
    }
}
