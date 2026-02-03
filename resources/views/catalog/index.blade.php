@extends('layouts.app')

@section('title', 'Katalog Mainan')
@section('header_title', 'Katalog Mainan')
@section('header_subtitle', 'Pilih Mainan Kesukaanmu')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card bg-white">
            <div class="card-body">
                <form action="{{ route('user.rent') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama mainan atau kategori..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('user.rent') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($toys as $toy)
    <div class="col-md-4 mb-4">
        <div class="card bg-white h-100">
            <!-- Placeholder for Image -->
            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                <span class="text-muted"><i class="fas fa-image fa-3x"></i></span>
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $toy->nama }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">{{ optional($toy->category)->name ?? 'Tanpa Kategori' }}</h6>
                <p class="card-text flex-grow-1">{{ Str::limit($toy->deskripsi, 100) }}</p>
                
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="h5 mb-0 text-primary">Rp {{ number_format($toy->harga_sewa, 0, ',', '.') }}</span>
                    @if($toy->stok > 0)
                        <span class="badge bg-success">Stok: {{ $toy->stok }}</span>
                    @else
                        <span class="badge bg-danger">Stok Habis</span>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white border-top-0">
                <div class="d-grid">
                    <div class="d-flex gap-2">
                        @if($toy->stok > 0)
                            <form action="{{ route('user.rent.process', $toy->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary w-100" onclick="return confirm('Apakah Anda yakin ingin menyewa mainan ini?')">Sewa Sekarang</button>
                            </form>
                            <form action="{{ route('user.cart.add.toy', $toy->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Tambah ke Keranjang</button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Tidak Tersedia</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            Tidak ada mainan yang ditemukan.
        </div>
    </div>
    @endforelse
</div>
@endsection
