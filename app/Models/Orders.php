<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'kode_pemesanan','id_booking','no_meja','id_user','no_hp','id_status','subtotal',
        'id_sales_type','id_type_payment','id_admin'


    ];

    public $timestamps = true;

    public function user(){
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function detail(){
        return $this->hasMany(DetailOrder::class, 'id_order' ,'id');
    }
    public function tabel(){
        return $this->belongsTo(Tabel::class, 'id_tabel','id');
    }
    public function status(){
        return $this->belongsTo(StatusOrder::class, 'id_status', 'id');
    }

    public function sales_type(){
        return $this->belongsTo(SalesType::class,'id_sales_type','id');
    }

    public function payment(){
        return $this->belongsTo(TypePayment::class, 'id_type_payment');
    }
    public function booking(){
        return $this->belongsTo(BookingTempat::class, 'id_booking', 'id');
    }
}
