<?php

// namespace App\Exports;

// use App\Models\Cinema;
// use Maatwebsite\Excel\Concerns\FromCollection;

// class CinemaExport implements FromCollection
// {
//     /**
//     * @return \Illuminate\Support\Collection
//     */
//     public function collection()
//     {
//         return Cinema::all();
//     }
// }

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping; // buat bikin td

class CinemaExport implements FromCollection , WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan di excel
        return Cinema::orderBy('created_at', 'ASC')->get();  //all : semua, limit : beberapa , orderBy : terbaru-terlama
    }

    //menentukan th
    public function headings(): array
    {
        return ["No", 'Nama Bioskop', 'Lokasi'];
    }

    //menentukan td
    public function map($cinema): array
    {
        return [
            //menambahkan $key diatas dari 1 dst
            ++$this->key,
            $cinema->name,
            $cinema->location
        ];
    }
}

