@extends('layout.template_admin')
@section('title')
    <title>Form Tambah Murid</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Murid</h4>
                    <form action="/murid/store" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_murid">Nama Murid</label>
                            <input type="text" class="form-control" id="nama_murid" name="nama_murid"
                                placeholder="Masukkan Nama Murid" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Murid</label>
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                placeholder="Masukkan Alamat Murid" required>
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
                        <div class="form-group">
                            <label for="kelas">Jenis Kelamin</label>
                            <select class="form-control" id="kelas" name="kelas" required>
                                <option value="">Pilih Kelas</option>
                                <option value="Kelas Shifir A">Kelas Shifir A</option>
                                <option value="Kelas Shifir B">Kelas Shifir B</option>
                                <option value="Kelas 1">Kelas 1</option>
                                <option value="Kelas 2">Kelas 2</option>
                                <option value="Kelas 3">Kelas 3</option>
                                <option value="Kelas 4">Kelas 4</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection