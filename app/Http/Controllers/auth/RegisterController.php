<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Kategori;
use App\Models\SubKategori;
use Jenssegers\Agent\Agent;

class RegisterController extends Controller
{
    //

    public function regis(){
        $kategori = Kategori::all();
        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.auth.registration', compact('kategori','subkatDrink','subkatFood'));

		}else{
            return view('mobile.auth.registration', compact('kategori','subkatDrink','subkatFood'));
		}
    }

    public function store(Request $request){
        // dd($request);
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:dns', 'max:255', 'unique:users'],
            'password' => ['required', 'min:8'],
        ]);


            $datauser = [
                'nama' => $request->nama,
                // 'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ];
            // dd($datauser);
            $user= User::create($datauser);
            //event(new Registered($user));
            // Auth::login($user);

            return redirect('Login')->with('Success', 'Registration Successfull ! Please Cek your Email For Activation Login');







    }
}