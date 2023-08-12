<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User_Member extends Authenticatable implements MustVerifyEmail{
    use HasFactory, Notifiable;
    protected $table = 'users';

    protected $fillable = [
        'nama', 'email', 'username','password','image',
    ];

    public $timestamps = false;

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function booking_tempat(){
        return $this->hasMany(BookingTempat::class, 'id_user','id');
    }

    public function order(){
        return $this->hasMany(Orders::class, 'id_user','id');
    }
}
