<?php

namespace App\Http\Controllers;
use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\User;
use App\Models\Orders;
Use App\Models\DetailOrder;
use App\Models\BookingTempat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;
use App\Models\Point_User;
use App\Models\Notify_user;
use App\Models\Taxes;
use App\Models\VocherClaimUser;
use Illuminate\Support\Facades\Storage;


class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('loginCek');
    }

    public function dashboardUser(){
        $kategori = Kategori::all();

        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $Orderhistory = Orders::where('id_user',  Auth::id())->get();
        $booking_history = BookingTempat::where('id_user',  Auth::id())->get();
        $point = Point_User::where('id_user', Auth::id())->orderBy('id', 'DESC')->sum('point_in');
        $notif =  Notify_user::where('status','belum di baca')->count();
        $vocher = VocherClaimUser::where('id_user', Auth::id())->get();

        // $order = Orders::where('id', $request->idOrder)->first();
        // $detail = DetailOrder::where('id_order', $order->id)->get();
        // $taxs = Taxes::all();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.auth.dashboard-user', compact('kategori','subkatDrink','subkatFood','Orderhistory','booking_history','point','notif'));

		}else{
            return view('mobile.auth.dashboard-user', compact('kategori','subkatDrink','subkatFood','Orderhistory','booking_history','point','notif', 'vocher'));
		}
    }

    public function detailOrder($idx){
        $order = Orders::where('id', $idx)->first();
        $detail = DetailOrder::where('id_order', $order->id)->get();
        $taxs = Taxes::all();
        $totalDis = 0;
        $subtotal = 0;
         foreach( $detail as $k =>  $cart){


            $subtotal = $subtotal + $cart['qty'] * str_replace(".", "", $cart['harga']);
		}

        return view('mobile.auth.detail-order', compact('subtotal','order','detail', 'taxs','totalDis'));
    }

    public function updateProfile(Request $request, $id){


        $user = User::find($id);
        $user->nama = $request->nama;
        //$user->username = $request->username;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;


        if ($request->file('image')){

            $storage_path = $user->id.'/';
            $destinationPath = public_path().'/profile-image/'.$storage_path;
            if(isset($user->image)){
                $image = $user->image;

                if(file_exists($destinationPath.$image)){
                    unlink($destinationPath.$image);
                }
            }

            $file = $request->file('image');
            $fileName = $file->getClientOriginalName();
            $user->image = $fileName;

            if(!file_exists($destinationPath)){
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath,$fileName);
        }


        //dd($user);
        $user->save();
        return redirect()->route('profile')->with('success', 'Data Berhasil Di Edit');

    }

    public function notif_user(){
        $notif_user = Notify_user::where('id_user', Auth::id())->get();
        $kategori   = Kategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $agent = new Agent();

        // $meja = Session::get('nomer');

        if($agent->isDesktop()){
            return view('dekstop.menu.notif', compact('subkatFood','subkatDrink','kategori','notif_user','notif'));

        }else{
            return view ('mobile.menu.notif', compact( 'subkatFood','subkatDrink','kategori','notif_user','notif'));
        }
    }

    public function updateSatatusNotif(Request $request, $id){

        $not = Notify_user::find($id);
        $not->status = $request->data['status'];
        $not->save();
        return response()->json(['success '=> 1, 'data'=>$not]);
    }


    public function updateMasStatus(Request $request){
        $not_status = Notify_user::where('status','belum di baca')->get();

        foreach($not_status as $key ){
            $key->status =  $request->data['status'];

            $key->save();
        }

        return response()->json([
            'success' => 1,
            'data' => $key
        ]);
    }
    public function qrVocher($id){
        // $dec = decrypt($id);
        $vocher = VocherClaimUser::where('id', $id)->first();
        // dd($vocher);
        return view('mobile.auth.qr_vocher', compact('vocher'));
    }
}
