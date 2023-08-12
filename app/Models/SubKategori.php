<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKategori extends Model
{
    use HasFactory;

    protected $table = 'sub_kategori_menu';
    protected $fillable = [
        'id_kategori',
        'sub_kategori',

    ];

    public $timestamps = false;


    public function scopeFilter($query, array $filters){

        // $query->when( $filters['search'] ?? false, function($query, $search){
    
        //     return $query->where( 'nama_menu', 'LIKE','%'. $search .'%');
        // });

        $query->when($filters['filter'] ?? false, function($query, $filter){
            return $query->where('id', $filter);
        });
    
     }

    public function kategori(){ //fungsi yang berelasi dengan model Kategori
        return $this->belongsTo(Kategori::class, 'id_kategori','id');
    }
    public function menu(){ // fungsi yang berelasi dengan model Menu
        return $this->hasMany(Menu::class, 'id_sub_kategori','id');
    }
}
