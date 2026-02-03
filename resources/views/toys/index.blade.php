@extends('layouts.app')

@section('title', 'Kelola Mainan')
@section('header_title', 'Kelola Mainan')
@section('header_subtitle', 'Daftar Mainan')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title">Daftar Mainan</h5>
                <a href="{{ route('admin.toys.create') }}" class="btn btn-primary">Tambah Mainan</a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Mainan</th>
                                <th>Kategori</th>
                                <th>Harga Sewa</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($toys as $index => $toy)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $toy->nama }}</td>
                                <td>{{ $toy->category->name ?? '-' }}</td>
                                <td>Rp {{ number_format($toy->harga_sewa, 0, ',', '.') }}</td>
                                <td>
                                    @if($toy->stok > 0)
                                        <span class="badge bg-success">{{ $toy->stok }}</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.toys.edit', $toy->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.toys.destroy', $toy->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mainan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data mainan.</td>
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
