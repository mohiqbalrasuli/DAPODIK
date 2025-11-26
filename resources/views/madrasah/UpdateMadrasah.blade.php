@extends('layout.template_admin')
@section('title')
    <title>Form Update Madrasah</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Update Data Madrasah</h4>
                    <form action="/madrasah/update/{{ $madrasah->id }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_madrasah">Nama Madrasah</label>
                            <input type="text" class="form-control" id="nama_madrasah" name="nama_madrasah" value="{{ $madrasah->nama_madrasah }}"
                                placeholder="Masukkan Nama Madrasah" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Madrasah</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $madrasah->alamat }}"
                                placeholder="Masukkan Alamat Madrasah" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_kepala">Nama Kepala Madrasah</label>
                            <input type="text" class="form-control" id="nama_kepala" name="nama_kepala" value="{{ $madrasah->nama_kepala }}"
                                placeholder="Masukkan Nama Kepala Madrasah" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection