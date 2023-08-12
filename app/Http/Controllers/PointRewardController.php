<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\Notify_user;
use App\Models\User;
use Session;
use App\Models\Point_User;
use App\Models\VocherClaimUser;
use App\Models\VocherGift;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Events\MessageCreated;

class PointRewardController extends Controller
{
    public function index(){ //fungsi pada halaman pertama
        $kategori = Kategori::all(); //mengambil semua data dari table kategori
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get(); // mengambil semua data dari table subkategori
        $menu = Menu::all()->take(4); // mengambil 4 data menu dari table menu
        $user = User::where('id', Auth::id())->first();
        $point = Point_User::where('id_user', Auth::id())->orderBy('id', 'DESC')->sum('point_in');
        $notif =  Notify_user::where('status','belum di baca')->count();
        $vocher_gift = VocherGift::all();
        $agent = new Agent();


		if($agent->isDesktop()){
            session()->flash('pop-up','notification');
            // return view ('dekstop.menu.point_reward', compact('kategori', 'subkatFood','subkatDrink','menu','user','notif'));

		}else{
            return view ('mobile.auth.point_reward', compact('kategori', 'subkatFood','subkatDrink','menu','user','point','notif','vocher_gift'));
        }
    }

    public function detailGift($slug){
        $kategori = Kategori::all(); //mengambil semua data dari table kategori
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get(); // mengambil semua data dari table subkategori
        $menu = Menu::all()->take(4); // mengambil 4 data menu dari table menu
        $user = User::where('id', Auth::id())->first();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $point = Point_User::where('id_user', Auth::id())->orderBy('id', 'DESC')->sum('point_in');
        $vocher = VocherGift::where('slug_vocher', $slug)->first();
        $agent = new Agent();


		if($agent->isDesktop()){
            session()->flash('pop-up','notification');
            // return view ('dekstop.menu.point_reward', compact('kategori', 'subkatFood','subkatDrink','menu','user','notif'));

		}else{
            return view ('mobile.auth.detail_gift', compact('kategori', 'subkatFood','subkatDrink','menu','user','point','notif','vocher'));
        }
    }
    public function kode($length=8){
        $str ='';
        $charecters=array_merge(range('A','Z'),range('a','z'));
        $max = count($charecters)-1;
        for($i = 0; $i < $length; $i++){
            $rand = mt_rand(0, $max);
            $str .=$charecters[$rand];
        }
        return $str;
    }
    public function claimVocher(Request $request){

        if(Auth::id()){
            $claim = new VocherClaimUser();
            $rand = $this->kode();
            $claim->id_user = Auth::id();
            $claim->id_vocher = $request->id_vocher;
            $claim->tanggal_claim = Carbon::now()->isoFormat('Y-M-D');
            $claim->flag = 'Belum di pakai';
            $claim ->kode_qr = $rand.'/'. Auth::id() .'/'.$request->id_vocher.'/'.$claim->tanggal_claim;
            // dd($claim);
            if($claim->save()){
                // $totalPoint = Point_User::where('id_user', $detail->id_user)->OrderBy('id_user', 'DESC')->first();
                    $point_user = new Point_User();
                    $point_user ->id_user =  $claim->id_user ;
                    $point_user->id_claim_gift = $claim->id;
                    $point_user->tanggal = Carbon::now()->toDateTimeString();
                    $point_user->point_in = '-'.$request->point;
                    $point_user->keterangan ='Point berkurang '.$request->point.' untuk claim Vocher ';

                    // dd($point_user);
                    $point_user->save();

                    $notify = new Notify_user();
                    $notify->id_user =  $claim->id_user;
                    $notify->message = 'Vocher Berhasil Di Claim '.$point_user->keterangan;
                    $notify->tanggal = Carbon::now()->toDateTimeString();
                    $notify->status = 'belum di baca';
                    $notify->save();

                    $message = [
                        'message' => $point_user->keterangan
                      ];
                    event(new MessageCreated($message));
            }
            return redirect()->back()->with('Success', 'Berhasil claim Vocher');
        }else{
            return redirect()->back()->with('fail', 'gagal claim Vocher');
        }

    }

}
