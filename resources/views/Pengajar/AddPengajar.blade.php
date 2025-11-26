@extends('layout.template_admin')
@section('title')
    <title>Form Tambah Pengajar</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Pengajar</h4>
                    <form action="/pengajar/store" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_pengajar">Nama Pengajar</label>
                            <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar"
                                placeholder="Masukkan Nama Pengajar" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Pengajar</label>
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                placeholder="Masukkan Alamat Pengajar" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                placeholder="Masukkan Tanggal Lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="madrasah_id">Madrasah</label>
                            <select class="form-control" id="madrasah_id" name="madrasah_id" required>
                                <option value="">Pilih Madrasah</option>
                                @foreach ($madrasahs as $madrasah)
                                    <option value="{{ $madrasah->id }}">{{ $madrasah->nama_madrasah }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection