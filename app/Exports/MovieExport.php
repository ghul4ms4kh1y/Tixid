<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping; // buat bikin td

//proses manipulasi tanggal dan waktu
use Carbon\Carbon;

class MovieExport implements FromCollection , WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan di excel
        return Movie::orderBy('created_at', 'DESC')->get();  //all : semua, limit : beberapa , orderBy : terbaru-terlama
    }

    //menentukan th
    public function headings(): array
    {
        return ["No", 'Judul', 'Durasi', 'Genre', 'Sutradara', 'Usia Minimal', 'Poster', 'Sinopsis','Status Aktif'];
    }

    //menentukan td
    public function map($movie): array
    {
        return [
            //menambahkan $key diatas dari 1 dst
            ++$this->key,
            $movie->title,
            //format ("H") : menagbil jam dari duration
            //format ("i") : menagbil Menit dari duration
            Carbon::parse($movie->duration)->format("H") . " Jam " . Carbon::parse($movie->duration)->format("i") . " Menit ",
            $movie->genre,
            $movie->director,
            $movie->age_rating . "+",
            //poster berupa url -> asset()
            asset("storage") . "/" . $movie->poster,
            $movie->description,
            //jika actived 1 maka muncul "aktif", jika tidak muncul maka "Non-Aktif"
            $movie->actived == 1 ? 'Aktif' : 'Non-Aktif'
        ];
    }
}
