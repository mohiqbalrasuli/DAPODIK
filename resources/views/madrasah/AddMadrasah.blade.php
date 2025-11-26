@extends('layout.template_admin')
@section('title')
    <title>Form Tambah Madrasah</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Madrasah</h4>
                    <form action="/madrasah/store" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_madrasah">Nama Madrasah</label>
                            <input type="text" class="form-control" id="nama_madrasah" name="nama_madrasah"
                                placeholder="Masukkan Nama Madrasah" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Madrasah</label>
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                placeholder="Masukkan Alamat Madrasah" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_kepala">Nama Kepala Madrasah</label>
                            <input type="text" class="form-control" id="nama_kepala" name="nama_kepala"
                                placeholder="Masukkan Nama Kepala Madrasah" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection