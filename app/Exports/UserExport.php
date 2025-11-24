<?php

// namespace App\Exports;

// use App\Models\User;
// use Maatwebsite\Excel\Concerns\FromCollection;

// class UserExport implements FromCollection
// {
//     /**
//     * @return \Illuminate\Support\Collection
//     */
//     public function collection()
//     {
//         return User::all();
//     }
// }


namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // buat bikin th
use Maatwebsite\Excel\Concerns\WithMapping; // buat bikin td

//proses manipulasi tanggal dan waktu
use Carbon\Carbon;

class UserExport implements FromCollection , WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //menentukan data yang akan dimunculkan di excel
        return User::orderBy('created_at', 'DESC')->get();  //all : semua, limit : beberapa , orderBy : terbaru-terlama
    }

    //menentukan th
    public function headings(): array
    {
        return ["No", 'Nama', 'Email', 'Role', 'Tanggal Bergabung'];
    }

    //menentukan td
    public function map($user): array
    {
        return [
            //menambahkan $key diatas dari 1 dst
            ++$this->key,
            $user->name,
            $user->email,
            $user->role,
            Carbon::parse($user->created_at)->format("d-m-Y")
        ];
    }
}




//BLM SELESAI BLM DIGANTI SEMUA , (?)BAGIAN TANGGAL BERGABUNGNYA GIMANA pake created_at
