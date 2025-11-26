<?php

namespace App\Http\Controllers;

use App\Models\Madrasah;
use Illuminate\Http\Request;

class MadrasahController extends Controller
{
    public function index()
    {
        $madrasah = Madrasah::all();
        return view('madrasah.DataMadrasah', compact('madrasah'));
    }
    public function create()
    {
        return view('madrasah.AddMadrasah');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_madrasah' => 'required',
            'alamat' => 'required',
            'nama_kepala' => 'required|unique:madrasahs,nama_kepala',
        ]);

        Madrasah::create([
            'nama_madrasah' => $request->nama_madrasah,
            'alamat' => $request->alamat,
            'nama_kepala' => $request->nama_kepala,
        ]);

        return redirect('/madrasah')->with('success', 'Madrasah berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $madrasah = Madrasah::findOrFail($id);
        return view('madrasah.UpdateMadrasah', compact('madrasah'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_madrasah' => 'required',
            'alamat' => 'required',
            'nama_kepala' => 'required|unique:madrasahs,nama_kepala,' . $id,
        ]);

        $madrasah = Madrasah::findOrFail($id);
        $madrasah->update([
            'nama_madrasah' => $request->nama_madrasah,
            'alamat' => $request->alamat,
            'nama_kepala' => $request->nama_kepala,
        ]);

        return redirect('/madrasah')->with('success', 'Madrasah berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $madrasah = Madrasah::findOrFail($id);
        $madrasah->delete();

        return redirect('/madrasah')->with('success', 'Madrasah berhasil dihapus.');
    }
}