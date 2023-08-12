<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori as ModelsKategori;
use App\Models\SubKategori as ModelsSubKategori;
use App\Models\Banner;
use App\Models\User;
use App\Models\Notify_user;
use App\Models\OptionModifier;
use App\Models\VarianMenu;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;
use Session;

class MenuController extends Controller


{

//     public function __construct()
//     {
//         $this->middleware('loginCek');
//     }

    public function index(){ //fungsi pada halaman pertama
        $kategori = ModelsKategori::all(); //mengambil semua data dari table kategori
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get(); // mengambil semua data dari table subkategori
        $menu = Menu::all()->take(4); // mengambil 4 data menu dari table menu
        $user = User::where('id', Auth::id())->first();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $agent = new Agent();


		if($agent->isDesktop()){
            session()->flash('pop-up','notification');
            return view ('dekstop.menu.index', compact('kategori', 'subkatFood','subkatDrink','menu','user','notif'));

		}else{
            return view ('mobile.menu.index', compact('kategori', 'subkatFood','subkatDrink','menu','user','notif'));
		}
        // ddd($kategori, $subkat);
         // mengembalikan hasil data dalam view di folder menu file index
    }

    public function allmenu(){ //fungsi pada halaman all menu

            $subkat = ModelsSubKategori::latest()->filter(request(['filter']))->get();

        $kategori = ModelsKategori::all(); //mengambil semua data dari table kategori
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();// mengambil semua data dari table subkategori
        $user = User::where('id', Auth::id())->first();
        $notif =  Notify_user::where('status','belum di baca')->count();

        $menu = Menu::latest()->filter(request(['search']))->filter(request(['filter']))->get();

        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.all-menu', compact('kategori', 'subkatFood','subkatDrink','menu','user','subkat','notif'));

		}else{
            return view ('mobile.menu.all-menu', compact('kategori', 'subkatFood','subkatDrink','menu','user','subkat','notif'));
		}
        //mengembalikan data pada view folder menu halaman all-menu
    }

    public function submenu($slug){ // function halaman sub kategori
        $kategori = ModelsKategori::all(); //mengambil semua data dari table kategori
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get(); // mengambil semua data dari table subkategori
        $judul = ModelsSubKategori::where('slug' ,$slug)->first(); // mengambil data dari id subkategori
        $banner1 = Banner::where('id_kategori', 1)->first(); //mengambil data banner yang dimana id_kategori nya bernilai 1
        $banner2 = Banner::where('id_kategori', 2)->first();//mengambil data banner yang dimana id_kategori nya bernilai 2
        $menusub = Menu::where('id_sub_kategori',  $judul->id)->get(); //mengambil data dati table menu yang dimana id_sub_kategori
        $notif =  Notify_user::where('status','belum di baca')->count();
        $user = User::where('id', Auth::id())->first();
      //   $meja = Session::get('nomer');
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.subkategori_menu', compact('kategori','subkatFood','subkatDrink','menusub','judul','banner1','banner2','user','notif'));

		}else{
            return view ('mobile.menu.subkategori_menu', compact('kategori','subkatFood','subkatDrink','menusub','judul','banner1','banner2','user','notif'));
		}

    }

    public function kat($slug){

        $judulkat= ModelsKategori::where('kategori_nama', $slug)->first();
        $sub_kat = ModelsSubKategori::where('id_kategori', $judulkat->id)->get();
        $subkat = ModelsSubKategori::where('id_kategori', $judulkat->id)->filter(request(['filter']))->get();
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get();
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();

        $subjudul = ModelsSubKategori::where('id_kategori', $slug)->get();


        $menukat = Menu::where('id_kategori', $judulkat->id)->latest()->filter(request(['search']))->filter(request(['filter']))->get(); //mengambil data dari table menu yang dimana id_kategori sesuai dengan
        $notif =  Notify_user::where('status','belum di baca')->count();
        $user = User::where('id', Auth::id())->first();

      //   $meja = Session::get('nomer');

        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.kategori_menu', compact('subkatFood','subkatDrink','menukat', 'judulkat','subjudul', 'user','subkat','sub_kat','notif'));

		}else{
            return view ('mobile.menu.kategori_menu', compact('subkatFood','subkatDrink','menukat', 'judulkat','subjudul', 'user','subkat','sub_kat','notif'));
		}

    }

    public function detail_menu($nama){ //function detail dari menu
        $detail = Menu::where('slug', $nama)->first(); // mengambil data dari table menu dengan id menu yang di minta
        // dd($detail);
        $detail_menu = Menu::where('id', $detail->id)->first();

        $variasi = VarianMenu::where('id_menu', $detail->id)->get();
        $additional = OptionModifier::where('id_group_modifier', $detail->id_group_modifier)->get();
        $kategori = ModelsKategori::all(); //mengambil semua data dari table kategori
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get(); // mengambil semua data dari table subkategori
        $menu = Menu::all()->take(4); //mengambil 4 data dari table menu
        // dd($detail);
        $notif =  Notify_user::where('status','belum di baca')->count();
        $user = User::where('id', Auth::id())->first();


      //   $meja = Session::get('nomer');
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.detail_menu', compact('detail','kategori','subkatFood','subkatDrink','menu','user','detail_menu','notif')); //mengembalikan data pada view di folder menu

		}else{
            return view ('mobile.menu.detail_menu', compact('detail','kategori','subkatFood','subkatDrink','menu','user','detail_menu','notif','variasi', 'additional'));
		}

    }

    public function contactUs(){
        $kategori = ModelsKategori::all();
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();
        $notif =  Notify_user::where('status','belum di baca')->count();
            $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.Contact-us', compact('kategori','subkatFood','subkatDrink','notif'));
		}else{
            return view ('mobile.menu.Contact-us', compact('kategori','subkatFood','subkatDrink','notif'));
		}

    }

    public function vipRoom(){
        $kategori = ModelsKategori::all();
        $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();
        $user = User::where('id', Auth::id())->first();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.VipRoom', compact('kategori','subkatFood','subkatDrink','user','notif'));
		}else{
            return view ('mobile.menu.VipRoom', compact('kategori','subkatFood','subkatDrink','user','notif'));
		}

    }


    public function menuNonMember(Request $request){

            if($request->has('nomer')){
                  Session::put('nomer', $request->nomer);
            }



            $subkat = ModelsSubKategori::latest()->filter(request(['filter']))->get();
            $kategori = ModelsKategori::all();
            $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get();
            $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();
            $user = User::where('id', Auth::id())->first();
            $notif =  Notify_user::where('status','belum di baca')->count();

            $menu = Menu::latest()->filter(request(['search']))->filter(request(['filter']))->get();


            $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.all-menu', compact('kategori', 'subkatFood','subkatDrink','menu','user','subkat','notif'));

		}else{
            return view ('mobile.menu.all-menu', compact('kategori', 'subkatFood','subkatDrink','menu','user','subkat','notif'));
		}
    }
    public function menuRoomOrder(Request $request){

            if($request->has('nomer') && $request->has('id_booking') && $request->has('code_book')){
                  Session::put('nomer', $request->nomer);
                  Session::put('id_booking', $request->id_booking);
                  Session::put('code_book', $request->code_book);
            }

            $subkat = ModelsSubKategori::latest()->filter(request(['filter']))->get();
            $kategori = ModelsKategori::all();
            $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get();
            $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();
            $user = User::where('id', Auth::id())->first();
            $notif =  Notify_user::where('status','belum di baca')->count();

            $menu = Menu::latest()->filter(request(['search']))->filter(request(['filter']))->get();
            $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.all-menu', compact('kategori', 'subkatFood','subkatDrink','menu','user','subkat','notif'));

		}else{
            return view ('mobile.menu.all-menu', compact('kategori', 'subkatFood','subkatDrink','menu','user','subkat','notif'));
		}
    }

    public function searchMenu(){
            $subkatDrink = ModelsSubKategori::where('id_kategori', 1)->get();
            $subkatFood = ModelsSubKategori::where('id_kategori', 2)->get();
            $user = User::where('id', Auth::id())->first();
            $subkat = ModelsSubKategori::latest()->filter(request(['filter']))->get();

            $menu = Menu::latest()->filter(request(['search']))->filter(request(['filter']))->get();

            $notif =  Notify_user::where('status','belum di baca')->count();

            $agent = new Agent();

            // $meja = Session::get('nomer');

		if($agent->isDesktop()){
            return view('dekstop.menu.search-menu', compact('subkatFood','subkatDrink','menu','user','subkat','notif'));

		}else{
            return view ('mobile.menu.search-menu', compact( 'subkatFood','subkatDrink','menu','user','subkat','notif'));
		}



    }


}
