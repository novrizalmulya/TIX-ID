<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
Use Maatwebsite\Excel\Concerns\WithHeadings;
Use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }

    public function headings(): array
    {
        return['No', 'Kode Promo', 'Total Potongan'];
    }

    public function map($promo): array
    {
        if ($promo->type == 'percent') {
        $totaL = $promo->discount . '%';
        }else{
            $totaL = 'Rp' . number_format($promo->discount, 0, ',', '.');
        }
        return[
            ++$this->key,
            $promo->promo_code,
            $totaL
        ];
    }
}
