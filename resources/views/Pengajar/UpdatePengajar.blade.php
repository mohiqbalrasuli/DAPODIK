@extends('layout.template_admin')
@section('title')
    <title>Form Update Pengajar</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Pengajar</h4>
                    <form action="/pengajar/update/{{ $pengajar->id }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_pengajar">Nama Pengajar</label>
                            <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar"
                                placeholder="Masukkan Nama Pengajar" value="{{ $pengajar->nama_pengajar }}" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Pengajar</label>
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                placeholder="Masukkan Alamat Pengajar" value="{{ $pengajar->alamat }}" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $pengajar->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $pengajar->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                placeholder="Masukkan Tanggal Lahir" value="{{ $pengajar->tanggal_lahir }}" required>
                        </div>
                        <div class="form-group">
                            <label for="madrasah_id">Madrasah</label>
                            <select class="form-control" id="madrasah_id" name="madrasah_id" required>
                                <option value="">Pilih Madrasah</option>
                                @foreach ($madrasahs as $madrasah)
                                    <option value="{{ $madrasah->id }}" {{ $pengajar->madrasah_id == $madrasah->id ? 'selected' : '' }}>{{ $madrasah->nama_madrasah }}</option>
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