<?php

// namespace App\Exports;

// use App\Models\Schedule;
// use Maatwebsite\Excel\Concerns\FromCollection;

// class ScheduleExport implements FromCollection
// {
//     /**
//     * @return \Illuminate\Support\Collection
//     */
//     public function collection()
//     {
//         return Schedule::all();
//     }
// }


namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping; // buat bikin td

//proses manipulasi tanggal dan waktu
use Carbon\Carbon;

class ScheduleExport implements FromCollection , WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan di excel
        return Schedule::orderBy('created_at', 'DESC')->get();  //all : semua, limit : beberapa , orderBy : terbaru-terlama
    }

    //menentukan th
    public function headings(): array
    {
        return ["No", 'Bioskop', 'Film', 'Harga', 'Jadwal Tayang'];
    }

    //menentukan td
    public function map($schedule): array
    {
        return [
            //menambahkan $key diatas dari 1 dst
            ++$this->key,
            $schedule->cinema->name,
            $schedule->movie->title,
            "Rp." .number_format($schedule->price, 0, ',', '.'),
            //is_array : mengecek apakah data berupa array
            // ? implode() : jika array akan menggabungkan semua data di array dan memisahkannya dengan koma ','
            // : $schedule->hours : jika bukan array atau data biasa , akan langsung ditampilkan 
            is_array($schedule->hours) ? implode(', ', $schedule->hours) : $schedule->hours

        ];
    }
}

