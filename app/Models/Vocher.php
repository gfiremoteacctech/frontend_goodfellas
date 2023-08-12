<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vocher extends Model
{
    use HasFactory;
    protected $table = 'vocher';
    protected $fillabel = ['nama_promo','total_promo','present', 'image','status'];
    public $timestamps = false;


    public function detail(){
        return $this->hasMany(DetailOrder::class,'id_vocher','id');
    }
}
