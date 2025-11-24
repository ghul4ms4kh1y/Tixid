<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mendaftarkan softdeletes
    use SoftDeletes;

    //mendaftarkan column yang akan di isi oleh pengguna (column migration selain id dan timestamps)
    protected $fillable = ['name', 'location'];

    // karena cinema pegang posisi pertama (one to many:cinema dan schedules)
    //mendaftarkan jenis relasi
    // nama relasi fungsi /jamak tergantung jenisnya. schedule (many) jamak
    public function schedule(){
        // one to one : hasOne
        // one to many : hasMany
        return $this->hasMany(schedule::class);
    }
}
