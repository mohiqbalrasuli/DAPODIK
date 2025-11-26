@extends('layout.template_admin')
@section('title')
    <title>Data Madrasah</title>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title">Data Madrasah</h4>
                        <a href="/madrasah/create" class="btn btn-success"><i class="fas fa-plus"></i>
                            Tambah Madrasah</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nama Madrasah</th>
                                <th scope="col">Alamat Madrasah</th>
                                <th scope="col">Nama Kepala Madrasah</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($madrasah as $item)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $item->nama_madrasah }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{ $item->nama_kepala }}</td>
                                    <td>
                                        <a href="/madrasah/edit/{{ $item->id }}" class="btn btn-warning btn-sm"><i
                                                class="fas fa-edit"></i> Edit</a>
                                        <a href="/madrasah/delete/{{ $item->id }}" class="btn btn-danger btn-sm"><i
                                                class="fas fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            })
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}'
            })
        </script>
    @endif
@endsection