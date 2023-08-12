<?php

namespace App\Http\Controllers;
use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;
use App\Mail\GoodfellasMail;
use App\Models\Notify_user;
use Illuminate\Support\Facades\Mail;
use Session;

class ContactUsController extends Controller
{
    public function contactUs(){
        $kategori = Kategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();

        $notif =  Notify_user::where('status','belum di baca')->count();
            $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.menu.Contact-us', compact('kategori','subkatFood','subkatDrink','notif'));
		}else{
            return view ('mobile.menu.Contact-us', compact('kategori','subkatFood','subkatDrink','notif'));
		}

    }

    public function postMessage(Request $request){
        $email = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message
        ];

        Mail::to('goodfellas@gf-internasional.com')->send(New GoodfellasMail( $email));
        ContactUs::create( $email);
        return back()->with('message_send', 'Youre Message has been send successfully!!');

    }
}
