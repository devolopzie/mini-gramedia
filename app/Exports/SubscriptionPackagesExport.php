<?php

namespace App\Exports;

use App\Models\SubscriptionPackage;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SubscriptionPackagesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection(): Collection
    {
        return SubscriptionPackage::withCount([
            'subscriptionPackageBooks as jumlah_buku',
            'subscriptionPackageUsers as pelanggan_aktif' => function ($query) {
                $query->where('expired_date', '>=', now()->toDateString());
            }
        ])->get();
    }

    public function headings(): array
    {
        return [
            ['Data Paket Langganan dengan Buku dan Pengguna'],
            [
                'Nomor',
                'Nama Paket Langganan',
                'Harga',
                'Jumlah Buku',
                'Pelanggan Aktif',
            ],
        ];
    }

    private $no = 0;

    public function map($package): array
    {
        return [
            ++$this->no,
            $package->name,
            'Rp ' . number_format($package->price, 0, ',', '.'),
            $package->jumlah_buku ?? 0,
            $package->pelanggan_aktif ?? 0,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $totalRows = $this->collection()->count() + 2;

        // Merge sel A1 sampai E1 untuk judul dan rata tengah
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        return [
            // Judul seperti tag h2 (font size 16 dan bold)
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 16,
                ],
            ],

            // Header tebal dengan warna abu-abu (Baris 2)
            2 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D1D5DB'],
                ],
            ],

            // Tabel diberi border dari baris header sampai baris terakhir
            "A2:E{$totalRows}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}
