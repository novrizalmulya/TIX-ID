<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    //daftarin softdelete
    use SoftDeletes;
    //mendaftarkan detail data column agar data tersebut dapat di isi
    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    // array : [], json : {}/ "[]"
    // di migration support json biar si data di json menggunakan format array
    protected function casts(): array {
        return [
            'hours'=> 'array'
        ];
    }

    // mendefinisikan relasi ke cinema karena ke cinema nya one jadi tunggal
    public function cinema()
    {
        // karena schedules ada di posisi 2 jadi menggunakan fungsi belongsTo untuk menyambungkan
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
