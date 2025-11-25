<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //daftarin softdelete
    use SoftDeletes;
//mendaftarkan detail data column agar data tersebut dapat di isi
    protected $fillable = ['name', 'location'];

    // mendefinisikan relasi, karena ke schedule nya many jadi jamak (S)
    public function schedule()
    {
        // hasmany : one to many
        // hasone : one to one
        return $this->hasMany(Schedule::class);
    }
}
