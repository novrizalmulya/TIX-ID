<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promo extends Model
{
     //daftarin softdelete
    use SoftDeletes;
    //mendaftarkan detail data column agar data tersebut dapat di isi
    protected $fillable = ['promo_code', 'discount', 'type', 'actived'];
}
