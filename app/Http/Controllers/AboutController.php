<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubKategori;
use App\Models\Kategori;
use App\Models\Notify_user;
use Jenssegers\Agent\Agent;

class AboutController extends Controller
{
    public function about(){
        $kategori = Kategori::all();
        $subkat = SubKategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.about', compact('kategori','subkat','subkatDrink','subkatFood','notif'));

		}else{
            return view('mobile.menu.about', compact('kategori','subkat', 'subkatDrink','subkatFood','notif'));
		}
    }
}
