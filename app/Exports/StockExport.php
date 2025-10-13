<?php

namespace App\Exports;

use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class StockExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $filters;
    
    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Get collection of stocks
     */
    public function collection()
    {
        $query = Stock::with(['product.category', 'ruko'])
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->select('stocks.*');

        // Apply filters
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.code', 'like', "%{$search}%")
                  ->orWhere('products.barcode', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['category_id'])) {
            $query->where('products.category_id', $this->filters['category_id']);
        }

        if (!empty($this->filters['ruko_id'])) {
            $query->where('stocks.ruko_id', $this->filters['ruko_id']);
        }

        if (!empty($this->filters['status'])) {
            if ($this->filters['status'] == 'low') {
                $query->whereRaw('stocks.quantity <= products.min_stock');
            } elseif ($this->filters['status'] == 'out') {
                $query->where('stocks.quantity', 0);
            } elseif ($this->filters['status'] == 'available') {
                $query->whereRaw('stocks.quantity > products.min_stock');
            }
        }

        return $query->get();
    }

    /**
     * Define headings
     */
    public function headings(): array
    {
        return [
            'No',
            'Kode Produk',
            'Nama Produk',
            'Kategori',
            'Ruko',
            'Satuan',
            'Jumlah Stok',
            'Stok Minimum',
            'Harga Satuan',
            'Total Nilai',
            'Status'
        ];
    }

    /**
     * Map data for each row
     */
    public function map($stock): array
    {
        static $no = 0;
        $no++;

        $status = 'Tersedia';
        if ($stock->quantity == 0) {
            $status = 'Habis';
        } elseif ($stock->quantity <= $stock->product->min_stock) {
            $status = 'Rendah';
        }

        return [
            $no,
            $stock->product->code,
            $stock->product->name,
            $stock->product->category->name,
            $stock->ruko->ruko_name,
            $stock->product->unit,
            $stock->quantity,
            $stock->product->min_stock,
            $stock->product->price,
            $stock->quantity * $stock->product->price,
            $status
        ];
    }

    /**
     * Define styles
     */
    public function styles(Worksheet $sheet)
    {
        // Style header
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2563EB']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Auto-fit row height
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Apply borders to all data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A1:K{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ]);

        // Center align numeric columns
        $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("G2:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("H2:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("I2:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("J2:J{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("K2:K{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Number format for currency
        $sheet->getStyle("I2:J{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');

        return [];
    }

    /**
     * Define column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 15,  // Kode
            'C' => 30,  // Nama Produk
            'D' => 20,  // Kategori
            'E' => 20,  // Ruko
            'F' => 10,  // Satuan
            'G' => 12,  // Jumlah Stok
            'H' => 12,  // Stok Min
            'I' => 15,  // Harga
            'J' => 18,  // Total Nilai
            'K' => 12,  // Status
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Laporan Stok';
    }
}