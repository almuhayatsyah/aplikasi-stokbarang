@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Keuangan</h5>
                <div>
                    <select class="form-select form-select-sm" id="filterPeriod" style="width: 150px; display: inline-block;">
                        <option value="daily" {{ $filter == 'daily' ? 'selected' : '' }}>Harian</option>
                        <option value="weekly" {{ $filter == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                        <option value="monthly" {{ $filter == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                        <option value="yearly" {{ $filter == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <h6 class="text-muted mb-3">Periode: <strong>{{ $periodLabel }}</strong></h6>
                
                <!-- Helper Info -->
                <div class="alert alert-info mb-4" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Panduan:</strong> Pilih periode laporan (Harian/Mingguan/Bulanan/Tahunan) di dropdown atas. Klik <strong>"Detail"</strong> untuk melihat rincian transaksi, atau <strong>"Hapus"</strong> untuk menghapus transaksi (hati-hati, data tidak bisa dikembalikan).
                </div>
                
                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-label-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="mb-1">Omset Kotor</p>
                                        <h4 class="mb-0">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</h4>
                                    </div>
                                    <div class="avatar flex-shrink-0">
                                        <div class="avatar-initial bg-primary rounded">
                                            <i class="bx bx-dollar fs-2"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-label-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="mb-1">Modal HPP</p>
                                        <h4 class="mb-0">Rp {{ number_format($totalCost, 0, ',', '.') }}</h4>
                                    </div>
                                    <div class="avatar flex-shrink-0">
                                        <div class="avatar-initial bg-warning rounded">
                                            <i class="bx bx-receipt fs-2"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-label-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="mb-1"><strong>Laba Bersih</strong></p>
                                        <h4 class="mb-0 text-success">Rp {{ number_format($netProfit, 0, ',', '.') }}</h4>
                                    </div>
                                    <div class="avatar flex-shrink-0">
                                        <div class="avatar-initial bg-success rounded">
                                            <i class="bx bx-trending-up fs-2"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Export Buttons -->
                <div class="mb-3">
                    <a href="{{ route('reports.pdf', ['filter' => $filter]) }}" class="btn btn-danger btn-sm">
                        <i class="bx bxs-file-pdf me-1"></i> Export PDF
                    </a>
                    <a href="{{ route('reports.excel', ['filter' => $filter]) }}" class="btn btn-success btn-sm">
                        <i class="bx bxs-file me-1"></i> Export Excel
                    </a>
                </div>

                <!-- Transactions Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Keuntungan</th>
                                <th>Detail</th>
                                <th>Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                            <tr>
                                <td>#{{ $transaction->id }}</td>
                                <td>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                                <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                <td><strong class="text-success">Rp {{ number_format($transaction->profit, 0, ',', '.') }}</strong></td>
                                <td>
                                    <button class="btn btn-sm btn-info view-detail" 
                                            data-id="{{ $transaction->id }}">
                                        <i class="bx bx-show"></i> Detail
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-danger delete-transaction" 
                                            data-id="{{ $transaction->id }}"
                                            data-date="{{ $transaction->transaction_date->format('d/m/Y H:i') }}">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada transaksi di periode ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $transactions->appends(['filter' => $filter])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Filter change
    $('#filterPeriod').on('change', function() {
        window.location.href = '{{ route("reports.index") }}?filter=' + $(this).val();
    });

    // View detail
    $('.view-detail').on('click', function() {
        const transactionId = $(this).data('id');
        
        $('#detailModal').modal('show');
        
        // Fetch transaction details
        const transaction = @json($transactions->items());
        const trans = transaction.find(t => t.id === transactionId);
        
        if (trans) {
            let html = `
                <div class="mb-3">
                    <strong>Transaksi #${trans.id}</strong><br>
                    <small class="text-muted">${new Date(trans.transaction_date).toLocaleString('id-ID')}</small>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            trans.items.forEach(item => {
                html += `
                    <tr>
                        <td>${item.product.name}</td>
                        <td>${item.quantity}</td>
                        <td>Rp ${item.price.toLocaleString('id-ID')}</td>
                        <td>Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });
            
            html += `
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td><strong>Rp ${trans.total_amount.toLocaleString('id-ID')}</strong></td>
                        </tr>
                        <tr class="table-success">
                            <td colspan="3" class="text-end"><strong>Laba:</strong></td>
                            <td><strong class="text-success">Rp ${trans.profit.toLocaleString('id-ID')}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            `;
            
            $('#detailContent').html(html);
        }
    });

    // Delete transaction
    $('.delete-transaction').on('click', function() {
        const transactionId = $(this).data('id');
        const transactionDate = $(this).data('date');
        
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            html: `Transaksi <strong>#${transactionId}</strong><br><small>${transactionDate}</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Menghapus...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Delete via AJAX
                $.ajax({
                    url: `/reports/transactions/${transactionId}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus transaksi'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
