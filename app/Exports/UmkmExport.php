<?php

namespace App\Exports;

use App\Models\Umkm;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UmkmExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Umkm::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Usaha',
            'Kategori',
            'Pemilik',
            'Alamat',
            'Telepon',
        ];
    }

    public function map($umkm): array
    {
        static $no = 1;

        return [
            $no++,
            $umkm->nama_usaha,
            $umkm->kategori,
            $umkm->pemilik,
            $umkm->alamat,
            $umkm->telepon,
        ];
    }
}