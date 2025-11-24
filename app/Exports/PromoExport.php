<?php

// namespace App\Exports;

// use App\Models\Promo;
// use Maatwebsite\Excel\Concerns\FromCollection;

// class PromoExport implements FromCollection
// {
//     /**
//     * @return \Illuminate\Support\Collection
//     */
//     public function collection()
//     {
//         return Promo::all();
//     }
// }


namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping; // buat bikin td


class PromoExport implements FromCollection , WithHeadings, WithMapping
{
    private $key = 0;


    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan di excel
        return Promo::orderBy('created_at', 'DESC')->get();  //all : semua, limit : beberapa , orderBy : terbaru-terlama
    }

    //menentukan th
    public function headings(): array
    {
        return ["No", 'Kode Promo', 'Total Potongan'];
    }

    //menentukan td
    public function map($promo): array
    {

        $potongan = $promo->type === 'percent' ? $promo->discount . '%' : 'Rp. ' . number_format($promo->discount, 0, ',', '.');

        return [
            //menambahkan $key diatas dari 1 dst
            ++$this->key,
            $promo->promo_code,
            $potongan

        ];
    }
}
