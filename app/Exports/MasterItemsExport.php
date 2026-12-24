<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemsExport implements FromCollection, WithHeadings, WithMapping
{
    private $no = 0;

    public function collection()
    {
        return MasterItem::with('categories')->orderBy('id')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori',
            'Nama Items',
            'Nama Supplier',
            'Harga',
            'Laba',
            'Harga Jual',
        ];
    }

    public function map($item): array
    {
        $this->no++;
        $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);
        $kategori = $item->categories->pluck('nama')->implode(', ');

        return [
            $this->no,
            $kategori ?: '-',
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba . '%',
            round($hargaJual),
        ];
    }
}
