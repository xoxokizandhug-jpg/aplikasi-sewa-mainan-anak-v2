@extends('layouts.app')

@section('title', 'Katalog Paket Sewa')
@section('header_title', 'Paket Sewa')
@section('header_subtitle', 'Pilih Paket Hemat')

@section('content')
<div class="row">
    @forelse($packages as $package)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0 text-white">{{ $package->name }}</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p class="card-text text-muted">{{ $package->description }}</p>
                <h4 class="text-primary mb-3">Rp {{ number_format($package->price, 0, ',', '.') }} <small class="text-muted text-sm">/ {{ $package->duration_days }} Hari</small></h4>
                
                <h6 class="font-weight-bold">Isi Paket:</h6>
                <ul class="list-unstyled mb-4">
                    @foreach($package->toys as $toy)
                        <li><i class="fas fa-check text-success mr-2"></i> {{ $toy->nama }} ({{ $toy->pivot->quantity }}x)</li>
                    @endforeach
                </ul>

                <div class="mt-auto">
                    <form action="{{ route('user.cart.add.package', $package->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">Tambah Paket ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            Belum ada paket sewa yang tersedia saat ini.
        </div>
    </div>
    @endforelse
</div>
@endsection
