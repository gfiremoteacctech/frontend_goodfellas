<?php

namespace App\Http\Controllers;

use App\Models\BookingTempat;
use Illuminate\Http\Request;
use App\Models\DetailOrder;
use App\Models\Orders;
use App\Models\Menu;
use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\Tabel;
use App\Models\Vocher;
use App\Models\Taxes;
use App\Models\Notify_user;
use App\Models\OptionModifier;
use Session;
use App\Models\Point_User;
use App\Models\VarianMenu;
use Jenssegers\Agent\Agent;
use App\Models\VIPRoom;
use Illuminate\Support\Facades\Auth;


class CartController extends Controller
 {
//     public function __construct()
//     {
//         $this->middleware('loginCek');
//     }
    public function addcart(Request $request){

        $menu = Menu::where('id','=', $request->get('id'))->first();

        $ex = false;
        $exId = 0;
        $cart = Session::get('cart');

        if($cart){
            foreach($cart as $key=> $value){
                if($value['id'] == $request->get('id')){
//                  $ex = true;
                   // $exId = $key;
                }
            }
        }

        $count = 0;
        $currentPrice = 0;

        $currentPrice = $menu->harga;

        // if($ex == false){
            $cart[] = array(
                'id' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'image' => $menu->image,
                'harga' => $request->get('harga'),
                'qty' => $request->get('qty'),
                'id_varian' => $request->get('id_varian'),
                'nama_var' => $request->get('nama_var'),
                'additional' => $request->get('additional'),
                'catatan' => $request->get('catatan'),
                'type_id' => 4,
                'type_name' => 'Dine In',
            );
        // }else{
        //     $cart[$exId]['qty'] = $request->get('qty');
        // }

        Session::put('cart', $cart);
        Session::save();
        $cart = Session::get('cart');
        $noMeja = Session::get('nomer');
        $id_booking = Session::get('id_booking');
        $code_book = Session::get('code_book');
        $count = count($cart);
        return response()->json(['success' => 1, 'message'=> 'Data Tersimpan', 'data'=>$cart,'count'=>$count]);
    }


    public function hapus(Request $request){
        $cart = Session::get('cart');

        if($cart){
            foreach($cart as $key => $value){
                if($key == $request->get('id')){
                     unset($cart[$key]);
                }
            }
        }

        Session::put('cart', $cart);
        Session::save();
        $cart = Session::get('cart');

        $count = count($cart);
        return response()->json([
            'success' => 1,
            'message' =>'Data berhasil Dihapus',
            'data' =>$cart,
            'count' => $count
        ]);
    }

    public function addNoTabel(Request $request){
       $tabel = Tabel::where('id','=', $request->nomer)->first();
        return $tabel;


    }

    public function showcart(){
        $kategori = Kategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $no_tabel = Tabel::all();
        $Tax = Taxes::all();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $point = Point_User::where('id_user', Auth::id())->orderBy('id', 'DESC')->sum('point_in');
        $carts = Session::get('cart');



        $noMeja = Session::get('nomer');
        $id_booking = Session::get('id_booking');

        $vip = BookingTempat::where('id', $id_booking)->first();

        $code_book = Session::get('code_book');
        $subtotal = 0;

        // $carts = [];
        // dd($carts);
        if(isset($carts) === false){
			$carts = [];


		}else{
			foreach($carts as $cart){

                $subtotal = $subtotal + $cart['qty'] * str_replace(".", "", $cart['harga']);
			}
		}

            $agent = new Agent();


            if($agent->isDesktop()){
                return view ('dekstop.menu.cart', compact('carts', 'subtotal', 'kategori','subkatDrink','subkatFood', 'no_tabel','vocher','noMeja','notif','id_booking','code_book','point'));

            }else{
                return view ('mobile.menu.cart', compact('carts', 'subtotal', 'kategori','subkatDrink','subkatFood', 'no_tabel',
                'Tax',

                'noMeja','notif','id_booking','code_book','point','vip'));

            }

    }
}
