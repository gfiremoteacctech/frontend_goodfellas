<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodeOtp extends Model
{
    use HasFactory;
    protected $table = 'code_activation';
    protected $fillable = [
        'otp',
        'phone',
        'id_user'
    ];

    public $timestamps = false;

    public function user(){
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
