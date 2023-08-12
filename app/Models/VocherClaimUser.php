<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VocherClaimUser extends Model
{
    use HasFactory;
    protected $table = 'vocher_claim_user';
    protected $fillable  = ['id_user','id_vocher','tanggal_claim', 'flag', 'kode_qr'];
    public $timestamps = true;

    public function vocher(){
        return $this->belongsTo(VocherGift::class,'id_vocher','id');
    }
}
