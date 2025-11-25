<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    //daftarin softdelete
    use SoftDeletes;
    //mendaftarkan detail data column agar data tersebut dapat di isi
    protected $fillable = ['title', 'genre', 'duration', 'director', 'description', 'age_rating', 'poster','actived'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
