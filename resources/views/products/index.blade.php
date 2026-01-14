@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Produk</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal" id="addProductBtn">
                    <i class="fas fa-plus me-1"></i> Tambah Produk
                </button>
            </div>
            
            <!-- Helper Info -->
            <div class="alert alert-info mx-4 mt-3 mb-0" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Panduan:</strong> Klik tombol <strong>"Tambah Produk"</strong> untuk menambah produk baru. Gunakan tombol <strong>Edit</strong> untuk mengubah data, dan <strong>Delete</strong> untuk menghapus produk (pastikan produk tidak ada di transaksi).
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table id="productsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Produk</th>
                                <th>Stok</th>
                                <th>Harga Modal</th>
                                <th>Harga Jual</th>
                                <th>Margin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>
                                    <span class="badge bg-label-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                        {{ $product->stock }} pcs
                                    </span>
                                </td>
                                <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $margin = $product->selling_price - $product->purchase_price;
                                        $marginPercent = $product->purchase_price > 0 ? ($margin / $product->purchase_price * 100) : 0;
                                    @endphp
                                    <span class="text-success">+{{ number_format($marginPercent, 1) }}%</span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary edit-btn" 
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-stock="{{ $product->stock }}"
                                            data-purchase="{{ $product->purchase_price }}"
                                            data-selling="{{ $product->selling_price }}">
                                        <i class="fas fa-pen-to-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-danger delete-btn" 
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addProductForm">
                @csrf
                <div class="modal-body">
                    <!-- Helper Info -->
                    <div class="alert alert-light border mb-3" role="alert">
                        <small class="text-muted">
                            <i class="fas fa-lightbulb me-1"></i>
                            <strong>Tips:</strong> Isi semua data produk dengan lengkap. Pastikan <strong>Harga Jual</strong> lebih tinggi dari <strong>Harga Modal</strong> untuk mendapat keuntungan. Stok awal bisa diisi 0 jika produk belum masuk.
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="name" placeholder="Contoh: Minyak Goreng 1L" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" class="form-control" name="stock" value="0" min="0" placeholder="0" required>
                        <small class="text-muted">Jumlah produk yang tersedia saat ini</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Modal</label>
                        <input type="number" class="form-control" name="purchase_price" min="0" step="0.01" placeholder="15000" required>
                        <small class="text-muted">Harga beli dari supplier</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" name="selling_price" min="0" step="0.01" placeholder="18000" required>
                        <small class="text-muted">Harga jual ke customer (harus lebih tinggi dari modal)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editProductForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_product_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" id="edit_stock" name="stock" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Modal</label>
                        <input type="number" class="form-control" id="edit_purchase_price" name="purchase_price" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" id="edit_selling_price" name="selling_price" min="0" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // DataTable
    $('#productsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        }
    });

    // Add Product
    $('#addProductForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("products.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#addProductModal').modal('hide');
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
                    text: errorMsg
                });
            }
        });
    });

    // Edit Product - Show Modal
    $('.edit-btn').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const stock = $(this).data('stock');
        const purchase = $(this).data('purchase');
        const selling = $(this).data('selling');

        $('#edit_product_id').val(id);
        $('#edit_name').val(name);
        $('#edit_stock').val(stock);
        $('#edit_purchase_price').val(purchase);
        $('#edit_selling_price').val(selling);

        $('#editProductModal').modal('show');
    });

    // Edit Product - Submit
    $('#editProductForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#edit_product_id').val();
        
        $.ajax({
            url: '/products/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editProductModal').modal('hide');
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
                    text: errorMsg
                });
            }
        });
    });

    // Delete Product
    $('.delete-btn').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        Swal.fire({
            title: 'Hapus Produk?',
            text: `Apakah Anda yakin ingin menghapus "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/products/' + id,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: response.message,
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: xhr.responseJSON.message
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
