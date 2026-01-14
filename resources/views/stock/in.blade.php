@extends('layouts.admin')

@section('title', 'Barang Masuk')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Barang Masuk</h5>
            </div>
            
            <!-- Helper Info -->
            <div class="alert alert-info mx-4 mt-3 mb-0" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Panduan:</strong> Pilih produk yang ingin ditambah stoknya, lalu masukkan jumlah barang yang masuk. Stok akan otomatis bertambah setelah disimpan.
            </div>
            
            <div class="card-body">
                <form id="stockInForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Produk</label>
                        <select class="form-select" name="product_id" id="product_select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                    data-stock="{{ $product->stock }}"
                                    data-price="{{ $product->purchase_price }}">
                                {{ $product->name }} (Stok: {{ $product->stock }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Barang Masuk</label>
                        <input type="number" class="form-control" name="quantity" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Modal Baru (Opsional)</label>
                        <input type="number" class="form-control" name="purchase_price" id="purchase_price" step="0.01" min="0">
                        <small class="text-muted">Kosongkan jika tidak ada perubahan harga</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-package me-1"></i> Tambah Stok
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Barang Masuk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="stockMovementTable">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $movements = \App\Models\StockMovement::with('product')
                                    ->where('type', 'in')
                                    ->orderBy('created_at', 'desc')
                                    ->limit(20)
                                    ->get();
                            @endphp
                            @foreach($movements as $movement)
                            <tr>
                                <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $movement->product->name }}</td>
                                <td><span class="badge bg-label-success">+{{ $movement->quantity }}</span></td>
                                <td>{{ $movement->notes }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Auto-fill purchase price when product selected
    $('#product_select').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const currentPrice = selectedOption.data('price');
        $('#purchase_price').attr('placeholder', 'Harga saat ini: Rp ' + currentPrice.toLocaleString('id-ID'));
    });

    // Submit stock in form
    $('#stockInForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("stock.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 2000
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                let errorMsg = '';
                for (let key in errors) {
                    errorMsg += errors[key][0] + '\n';
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: errorMsg || xhr.responseJSON.message
                });
            }
        });
    });
});
</script>
@endpush
