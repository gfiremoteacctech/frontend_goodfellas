<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tabel extends Model
{
    use HasFactory;
    protected $table  = 'tabel';
    protected $primaryKey = 'id';
    protected $fillable = ['nomer'];

    public $timestamps = false;

    public function detailOrder(){
        return $this->hasMany(Orders::class,'id_tabel','id');
    }
}
