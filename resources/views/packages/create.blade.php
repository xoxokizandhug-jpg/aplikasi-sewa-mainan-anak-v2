@extends('layouts.app')

@section('title', 'Buat Paket Sewa')
@section('header_title', 'Kelola Paket Sewa')
@section('header_subtitle', 'Buat Paket Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card bg-white">
            <div class="card-header">
                <h5 class="card-title">Form Paket Sewa Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.packages.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Paket</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Harga Paket (Rp)</label>
                                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" min="0" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="duration_days" class="form-label">Durasi (Hari)</label>
                                    <input type="number" name="duration_days" class="form-control @error('duration_days') is-invalid @enderror" value="{{ old('duration_days', 7) }}" min="1" required>
                                    @error('duration_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label mb-2">Pilih Mainan untuk Paket</label>
                            <div class="border p-3 rounded" style="max-height: 400px; overflow-y: auto;">
                                @if($toys->isEmpty())
                                    <p class="text-muted text-center">Belum ada mainan tersedia.</p>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <thead>
                                                <tr>
                                                    <th style="width: 30px;">#</th>
                                                    <th>Mainan</th>
                                                    <th style="width: 80px;">Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($toys as $toy)
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input toy-checkbox" type="checkbox" name="toys[]" value="{{ $toy->id }}" id="toy_{{ $toy->id }}" {{ in_array($toy->id, old('toys', [])) ? 'checked' : '' }}>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <label class="form-check-label" for="toy_{{ $toy->id }}">
                                                            {{ $toy->nama }} <br>
                                                            <small class="text-muted">{{ $toy->category->name ?? '-' }} (Stok: {{ $toy->stok }})</small>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="quantities[{{ $toy->id }}]" class="form-control form-control-sm toy-qty" value="{{ old('quantities.'.$toy->id, 1) }}" min="1" max="{{ $toy->stok }}" {{ in_array($toy->id, old('toys', [])) ? '' : 'disabled' }}>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                            @error('toys')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.packages') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Enable/disable quantity input based on checkbox
        $('.toy-checkbox').change(function() {
            var toyId = $(this).val();
            var qtyInput = $('input[name="quantities[' + toyId + ']"]');
            
            if($(this).is(':checked')) {
                qtyInput.prop('disabled', false);
            } else {
                qtyInput.prop('disabled', true);
            }
        });
    });
</script>
@endpush
