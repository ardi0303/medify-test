@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('categories') }}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
                </div>
                <div class="card">
                    <div class="card-header">Detail Kategori</div>
                    <div class="card-body">
                        <table class="table-borderless table">
                            <tr>
                                <th width="30%">Kode</th>
                                <td>: {{ $data->kode }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>: {{ $data->nama }}</td>
                            </tr>
                        </table>

                        <a class="btn btn-info" href="{{ url('categories/form/edit/' . $data->id) }}">Edit</a>
                        <a class="btn btn-danger" href="{{ url('categories/delete/' . $data->id) }}"
                            onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        <a class="btn btn-success" href="{{ route('categories.print', $data->id) }}">Download PDF</a>

                        <h5 class="mt-4">Daftar Item dalam Kategori Ini</h5>
                        <table class="table-bordered table-striped table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>Supplier</th>
                                    <th>Harga Beli</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data->masterItems as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->jenis }}</td>
                                        <td>{{ $item->supplier }}</td>
                                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada item pada kategori ini</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
