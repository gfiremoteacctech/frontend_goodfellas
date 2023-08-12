<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';
    protected $fillable =[
        'nama',
        'email',
        'password',
        'id_level',
        'image',
    ];

    public $timestamps = false;

    public function level(){
        return $this->belongsTo(Level::class, 'id_level', 'id');
    }
}
