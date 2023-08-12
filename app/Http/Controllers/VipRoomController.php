<?php

namespace App\Http\Controllers;

use App\Http\Controllers\VipRoomController as ControllersVipRoomController;
use Illuminate\Http\Request;
use App\Models\SubKategori;
use App\Models\Kategori;
use App\Models\User;
use App\Models\BookingTempat;
use App\Models\TypeHarga;
use App\Models\VIPRoom;
use App\Models\Notify_user;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Carbon;

class VipRoomController extends Controller
{

    public function kodeBooking($length=8){
        $str ='';
        $charecters=array_merge(range('A','Z'),range('a','z'));
        $max = count($charecters)-1;
        for($i = 0; $i < $length; $i++){
            $rand = mt_rand(0, $max);
            $str .=$charecters[$rand];
        }
        return $str;
    }

    public function vipRoom(){
        $kategori = Kategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $user = User::where('id', Auth::id())->first();
        $room = VIPRoom::all();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.vip-room.VipRoom', compact('kategori','subkatDrink','subkatFood','user','room','notif'));

		}else{
            return view('mobile.vip-room.VipRoom', compact('kategori','subkatDrink','subkatFood','user','room','notif'));

		}
    }

    public function booking($slug){
        $rooms = VIPRoom::where('slug_room', $slug)->first();
        $room = VIPRoom::where('id',$rooms->id)->first();
        $kategori = Kategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $kode = BookingTempat::latest()->first();
        $user = User::where('id', Auth::id())->first();
        $typeHarga = TypeHarga::where('id_room', $room->id)->get();
        $notif =  Notify_user::where('status','belum di baca')->count();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.vip-room.form-booking', compact('room','kategori','subkatDrink','subkatFood','user','kode','rooms','typeHarga','notif'));

		}else{
            return view('mobile.vip-room.form-booking', compact('room','kategori','subkatDrink','subkatFood','user','kode','rooms', 'typeHarga','notif'));

		}
    }



    public function CekjamKosong(Request $request){
        $idroom = VIPRoom::where('type_room', $request->data['id_room'])->first();
    	$entryRoom = BookingTempat::where('id_room',$idroom->id)
    	->where('tanggal_booking', $request->data['tanggal_booking'])
    	->get();

    	$jamOperasional = [8,9,10,11,12,13,14,15,16,17,18,19,20]; // hardcode aja toh ganti jam operasional gak segampang itu ferguso
    	$jamTerpakai = [];
    	$jamKosongDugaan = [];
    	$jamKosongMemungkinkan = [];

    	//isi jam yang sudah di booking ( terpakai )
    	foreach($entryRoom as $record){
    		$jam = $record->jam_booking;
    		if($record->type_time === '3 Hour'){
    			for ($x = $record->jam_booking; $x <= $record->jam_booking + 3; $x++) {
    				array_push($jamTerpakai, $x);
    			}
    		}else{
    			for ($x = $record->jam_booking; $x <= $record->jam_booking + 8; $x++) {
    				array_push($jamTerpakai, $x);
    			}
    		}

    	}

    	$jamTerpakai = array_unique($jamTerpakai);
    	$jamKosongDugaan = array_diff($jamOperasional, $jamTerpakai);

    	if($request->data['type_time'] == '3 Hour'){
    		foreach($jamKosongDugaan as $jam){
    			$bisa = true;
    			for ($x = $jam; $x <= $jam + 3; $x++) {
    				//check apakah ada di dugaan kosong
    				$ada = in_array($x, $jamKosongDugaan);
    				if(!$ada){
    					$bisa = false;
    				}
    			}
    			if($bisa){
    				array_push($jamKosongMemungkinkan, $jam);
    			}
    		}
    	}else{
    		foreach($jamKosongDugaan as $jam){
    			$bisa = true;
    			for ($x = $jam; $x <= $jam + 8; $x++) {
    				//check apakah ada di dugaan kosong
    				$ada = in_array($x, $jamKosongDugaan);
    				if(!$ada){
    					$bisa = false;
    				}
    			}
    			if($bisa){
    				array_push($jamKosongMemungkinkan, $jam);
    			}
    		}
    	}


        //dd($jamOperasional, $jamTerpakai, $jamKosongDugaan, $jamKosongMemungkinkan);
    	return response()->json(['success' =>1, 'data'=>$jamKosongMemungkinkan]);

    }

    public function requestBooking(Request $request, $id){

        if(Auth::check()){
            $room = VIPRoom::where('id',$id)->first();
            $id_room = $room->id;
            $kode = $this->kodeBooking();
            $user = Auth::id();
            $booking = new BookingTempat;

            $booking->id_user =$user;
            // $booking->nomer_hp = $request->nomer_hp;
            $booking->kode_boking = $kode;
            $booking->id_room = $id_room;
            $booking->tanggal_booking = $request->tanggal_booking;
            $booking->type_time = $request->type_time;
            $booking->jam_booking = $request->jam_booking;
            $booking->bukti_pembayaran = $request->bukti_pembayaran;
            $booking->id_status = 1;


            if($file = $request->hasFile('bukti_pembayaran')){



                $file =$request->file('bukti_pembayaran');

                $fileName = $file->getClientOriginalName();

                $destination = public_path().'/asset/assets/image/bukti_pembayaran/';



                if(!file_exists($destination)){

                    mkdir($destination, 0777, true);

                }



                $file->move($destination, $fileName);

                $booking->bukti_pembayaran = 'https://goodfellas.id/asset/assets/image/bukti_pembayaran/'.$fileName;

            }

            $booking->save();
            // dd($booking);
        }

        // $booking->save();
        session()->flash('Success', $kode);
        return redirect()->back();
    }


}
