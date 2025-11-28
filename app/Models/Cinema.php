<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{

    //mengaktifkan softdeletes : menghapus tanpa benar-benar menghapus
    use SoftDeletes;

    //mendaftarkan column-column selain yg bawaannya, selain id dan timestamps softdeletes agar bisa diisi datanya ke column
    protected $fillable =['name', 'location'];

    //mendefinisikan relasi, one to many (cinema ke schedule)
    //many di schedule, jd nama fungsi jamak (s)
    public function schedules()
    {
        //panggil jenis relasi
        return $this->hasMany(Schedule::class);
    }
}

