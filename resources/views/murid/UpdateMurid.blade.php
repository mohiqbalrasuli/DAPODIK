@extends('layout.template_admin')
@section('title')
    <title>Form Update Murid</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Murid</h4>
                    <form action="/murid/update/{{ $murid->id }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_murid">Nama Murid</label>
                            <input type="text" class="form-control" id="nama_murid" name="nama_murid" value="{{ $murid->nama_murid }}"
                                placeholder="Masukkan Nama Murid" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Murid</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $murid->alamat}}"
                                placeholder="Masukkan Alamat Murid" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $murid->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $murid->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="{{ $murid->tanggal_lahir }}"
                                placeholder="Masukkan Tanggal Lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="madrasah_id">Madrasah</label>
                            <select class="form-control" id="madrasah_id" name="madrasah_id" required>
                                <option value="">Pilih Madrasah</option>
                                @foreach ($madrasahs as $madrasah)
                                    <option value="{{ $madrasah->id }}" {{ $murid->madrasah_id == $madrasah->id ? 'selected' : '' }}>{{ $madrasah->nama_madrasah }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="kelas">Jenis Kelamin</label>
                            <select class="form-control" id="kelas" name="kelas" required>
                                <option value="">Pilih Kelas</option>
                                <option value="Kelas Shifir A" {{ $murid->kelas == 'Kelas Shifir A' ? 'selected' : '' }}>Kelas Shifir A</option>
                                <option value="Kelas Shifir B" {{ $murid->kelas == 'Kelas Shifir B' ? 'selected' : '' }}>Kelas Shifir B</option>
                                <option value="Kelas 1" {{ $murid->kelas == 'Kelas 1' ? 'selected' : '' }}>Kelas 1</option>
                                <option value="Kelas 2" {{ $murid->kelas == 'Kelas 1' ? 'selected' : '' }}>Kelas 2</option>
                                <option value="Kelas 3" {{ $murid->kelas == 'Kelas 1' ? 'selected' : '' }}>Kelas 3</option>
                                <option value="Kelas 4" {{ $murid->kelas == 'Kelas 1' ? 'selected' : '' }}>Kelas 4</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection