<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingTempat extends Model
{
    use HasFactory;

    protected $table = 'booking_tempat';

    protected $fillabe = [

        'id_user',
        'nomer_hp',
        'kode_booking',
        'id_room',
        'tanggal_booking',
        'jam_booking',
        'bukti_pembayaran',
    ];

    public $timestamps = false;

    public function user(){
        return $this->belongsTo(User_Member::class, 'id_user', 'id');

    }

    public function room(){
        return $this->belongsTo(VIPRoom::class, 'id_room', 'id');
    }


}
