<?php

namespace App\DataTables;

use App\Models\Product;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class ProductDataTable extends DataTableAbstract
{
    /**
     * Build DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', 'admin.products.actions')
            ->addColumn('category_badge', function (Product $product) {
                if ($product->category) {
                    return '<span class="badge badge-info">' . htmlspecialchars($product->category) . '</span>';
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('price_format', function (Product $product) {
                return '<strong>Rp ' . number_format($product->price, 0, ',', '.') . '</strong>';
            })
            ->addColumn('stock_badge', function (Product $product) {
                if ($product->stock > 20) {
                    $badge = 'badge-success';
                } elseif ($product->stock > 5) {
                    $badge = 'badge-warning';
                } else {
                    $badge = 'badge-danger';
                }
                return '<span class="badge ' . $badge . '">' . $product->stock . '</span>';
            })
            ->addColumn('status_badge', function (Product $product) {
                $badge = $product->is_active ? 'badge-success' : 'badge-secondary';
                $text = $product->is_active ? 'Aktif' : 'Nonaktif';
                return '<span class="badge ' . $badge . '">' . $text . '</span>';
            })
            ->editColumn('name', function (Product $product) {
                return '<strong>' . htmlspecialchars($product->name) . '</strong><br><small class="text-muted">SKU: ' . ($product->sku ?? '-') . '</small>';
            })
            ->rawColumns(['action', 'category_badge', 'price_format', 'stock_badge', 'status_badge', 'name'])
            ->setRowClass('align-middle');
    }

    /**
     * Get the query object to be processed by dataTables.
     *
     * @param \App\Models\Product $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Product $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('id', 'desc');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('products-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('<"row"<"col-md-6"l><"col-md-6"f>><"row"<"col-md-12"B>t><"row"<"col-md-6"i><"col-md-6"p>>')
            ->orderBy([[0, 'desc']])
            ->selectStyleSingle()
            ->buttons([
                Button::make('create')
                    ->text('<i class="fa fa-plus"></i> Tambah Produk'),
                Button::make('excel')->text('<i class="fa fa-file-excel"></i> Unduh Excel'),
                Button::make('csv')->text('<i class="fa fa-file-csv"></i> Unduh CSV'),
                Button::make('print')->text('<i class="fa fa-print"></i> Cetak'),
                Button::make('reload')->text('<i class="fa fa-sync"></i> Segarkan'),
            ])
            ->pageLength(15)
            ->language([
                'sProcessing' => 'Memproses...',
                'sLengthMenu' => 'Tampil _MENU_ entri',
                'sZeroRecords' => 'Tidak ada data yang cocok',
                'sEmptyTable' => 'Tidak ada data di tabel',
                'sInfo' => 'Menampilkan _START_ ke _END_ dari _TOTAL_ entri',
                'sInfoEmpty' => 'Menampilkan 0 ke 0 dari 0 entri',
                'sInfoFiltered' => '(disaring dari _MAX_ entri total)',
                'sSearch' => 'Cari:',
                'oPaginate' => [
                    'sFirst' => 'Pertama',
                    'sPrevious' => '← Sebelumnya',
                    'sNext' => 'Selanjutnya →',
                    'sLast' => 'Terakhir',
                ],
            ]);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')
                ->title('No')
                ->width('50px')
                ->sortable(true)
                ->searchable(false),
            Column::make('name')
                ->title('Nama Produk')
                ->width('300px')
                ->searchable(true)
                ->sortable(true),
            Column::computed('category_badge')
                ->title('Kategori')
                ->sortable(false)
                ->searchable(false)
                ->width('150px'),
            Column::computed('price_format')
                ->title('Harga')
                ->sortable(false)
                ->searchable(false)
                ->width('150px'),
            Column::computed('stock_badge')
                ->title('Stock')
                ->sortable(false)
                ->searchable(false)
                ->width('100px'),
            Column::computed('status_badge')
                ->title('Status')
                ->sortable(false)
                ->searchable(false)
                ->width('100px'),
            Column::computed('action')
                ->title('Aksi')
                ->exportable(false)
                ->printable(false)
                ->width('200px'),
        ];
    }

    /**
     * Get filename for export.
     */
    protected function filename(): string
    {
        return 'products_' . date('YmdHis');
    }
}
