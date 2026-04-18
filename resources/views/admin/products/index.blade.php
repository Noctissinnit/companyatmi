@extends('layouts.app')

@section('title', 'Kelola Produk')
@section('breadcrumb', 'Produk')

@section('content')
<div class="row">
    <div class="col-12">
        {{-- Success Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Produk</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover" id="products-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('extra_css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
@endpush

@push('extra_js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.3/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.3/vfs_fonts.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#products-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admin.products.index') }}",
                columns: [
                    { data: 'id', name: 'id', width: '50px' },
                    { data: 'name', name: 'name', width: '250px' },
                    { data: 'category_badge', name: 'category_badge', sortable: false, searchable: false },
                    { data: 'price_format', name: 'price_format', sortable: false, searchable: false },
                    { data: 'stock_badge', name: 'stock_badge', sortable: false, searchable: false },
                    { data: 'status_badge', name: 'status_badge', sortable: false, searchable: false },
                    { data: 'action', name: 'action', sortable: false, searchable: false, width: '200px' },
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        text: '<i class="fa fa-plus"></i> Tambah Produk',
                        action: function () {
                            window.location.href = "{{ route('admin.products.create') }}";
                        }
                    },
                    'excel',
                    'csv',
                    'print',
                    {
                        text: '<i class="fa fa-sync"></i> Segarkan',
                        action: function ( e, dt, node, config ) {
                            dt.ajax.reload();
                        }
                    }
                ],
                pageLength: 15,
                language: {
                    "sProcessing":   "Memproses...",
                    "sLengthMenu":   "Tampil _MENU_ entri",
                    "sZeroRecords":  "Tidak ada data yang cocok",
                    "sEmptyTable":   "Tidak ada data di tabel",
                    "sInfo":         "Menampilkan _START_ ke _END_ dari _TOTAL_ entri",
                    "sInfoEmpty":    "Menampilkan 0 ke 0 dari 0 entri",
                    "sInfoFiltered": "(disaring dari _MAX_ entri total)",
                    "sSearch":       "Cari:",
                    "oPaginate": {
                        "sFirst":    "Pertama",
                        "sPrevious": "← Sebelumnya",
                        "sNext":     "Selanjutnya →",
                        "sLast":     "Terakhir"
                    }
                }
            });
        });
    </script>
@endpush
