@extends('layouts.admin')

@section('title', 'Transaksi Baru')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Transaksi Baru</h5>
            </div>
            
            <!-- Helper Info -->
            <div class="alert alert-info mx-4 mt-3 mb-0" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Panduan:</strong> Cari produk dengan mengetik nama di kolom pencarian, pilih produk, masukkan jumlah, lalu klik <strong>"Tambah ke Keranjang"</strong>. Setelah selesai, klik <strong>"Proses Transaksi"</strong>.
            </div>
            
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <label class="form-label">Cari Produk (Live Search)</label>
                        <select class="form-select" id="productSearch" style="width: 100%;">
                            <option value="">Ketik nama produk...</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="quantity" value="1" min="1">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-primary w-100" id="addToCart">
                            <i class="bx bx-plus"></i> Tambah
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="cartTable">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th width="100">Qty</th>
                                <th width="150">Harga</th>
                                <th width="150">Subtotal</th>
                                <th width="80">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartItems">
                            <tr class="text-center" id="emptyCart">
                                <td colspan="5" class="text-muted">Belum ada produk di keranjang</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-active">
                                <td colspan="3" class="text-end"><strong>TOTAL:</strong></td>
                                <td><strong id="grandTotal">Rp 0</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="button" class="btn btn-success btn-lg" id="saveTransaction" disabled>
                        <i class="bx bx-save me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let cart = [];

$(document).ready(function() {
    // Initialize Select2 with AJAX
    $('#productSearch').select2({
        theme: 'bootstrap-5',
        ajax: {
            url: '{{ route("transactions.search") }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.map(function(product) {
                        return {
                            id: product.id,
                            text: product.name + ' (Stok: ' + product.stock + ')',
                            stock: product.stock,
                            price: product.selling_price,
                            purchase_price: product.purchase_price
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 2,
        placeholder: 'Ketik nama produk...',
        allowClear: true
    });

    // Add to cart
    $('#addToCart').on('click', function() {
        const selectedProduct = $('#productSearch').select2('data')[0];
        const quantity = parseInt($('#quantity').val());

        if (!selectedProduct || !selectedProduct.id) {
            Swal.fire('Error', 'Pilih produk terlebih dahulu!', 'error');
            return;
        }

        if (quantity < 1) {
            Swal.fire('Error', 'Jumlah harus minimal 1!', 'error');
            return;
        }

        if (quantity > selectedProduct.stock) {
            Swal.fire('Error', `Stok tidak mencukupi! Tersedia: ${selectedProduct.stock}`, 'error');
            return;
        }

        // Check if product already in cart
        const existingIndex = cart.findIndex(item => item.product_id === selectedProduct.id);
        
        if (existingIndex >= 0) {
            cart[existingIndex].quantity += quantity;
        } else {
            cart.push({
                product_id: selectedProduct.id,
                name: selectedProduct.text.split(' (Stok:')[0],
                quantity: quantity,
                price: selectedProduct.price,
                stock: selectedProduct.stock
            });
        }

        renderCart();
        $('#productSearch').val(null).trigger('change');
        $('#quantity').val(1);
    });

    // Remove from cart
    $(document).on('click', '.remove-item', function() {
        const index = $(this).data('index');
        cart.splice(index, 1);
        renderCart();
    });

    // Update quantity in cart
    $(document).on('change', '.cart-qty', function() {
        const index = $(this).data('index');
        const newQty = parseInt($(this).val());
        const maxStock = cart[index].stock;

        if (newQty > maxStock) {
            Swal.fire('Error', `Stok maksimal: ${maxStock}`, 'error');
            $(this).val(cart[index].quantity);
            return;
        }

        cart[index].quantity = newQty;
        renderCart();
    });

    // Save transaction
    $('#saveTransaction').on('click', function() {
        if (cart.length === 0) {
            Swal.fire('Error', 'Keranjang masih kosong!', 'error');
            return;
        }

        Swal.fire({
            title: 'Simpan Transaksi?',
            text: `Total: Rp ${calculateTotal().toLocaleString('id-ID')}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                saveTransaction();
            }
        });
    });

    function renderCart() {
        const tbody = $('#cartItems');
        tbody.empty();

        if (cart.length === 0) {
            tbody.html('<tr class="text-center"><td colspan="5" class="text-muted">Belum ada produk di keranjang</td></tr>');
            $('#saveTransaction').prop('disabled', true);
        } else {
            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                tbody.append(`
                    <tr>
                        <td>${item.name}</td>
                        <td>
                            <input type="number" class="form-control form-control-sm cart-qty" 
                                   data-index="${index}" value="${item.quantity}" min="1" max="${item.stock}">
                        </td>
                        <td>Rp ${item.price.toLocaleString('id-ID')}</td>
                        <td><strong>Rp ${subtotal.toLocaleString('id-ID')}</strong></td>
                        <td>
                            <button class="btn btn-sm btn-danger remove-item" data-index="${index}">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
            $('#saveTransaction').prop('disabled', false);
        }

        $('#grandTotal').text('Rp ' + calculateTotal().toLocaleString('id-ID'));
    }

    function calculateTotal() {
        return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }

    function saveTransaction() {
        $.ajax({
            url: '{{ route("transactions.store") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                items: cart
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    html: `
                        <p>${response.message}</p>
                        <p><strong>Total: Rp ${response.total.toLocaleString('id-ID')}</strong></p>
                        <p class="text-success">Keuntungan: Rp ${response.profit.toLocaleString('id-ID')}</p>
                    `,
                    timer: 3000
                }).then(() => {
                    cart = [];
                    renderCart();
                });
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: xhr.responseJSON.message || 'Terjadi kesalahan!'
                });
            }
        });
    }
});
</script>
@endpush
