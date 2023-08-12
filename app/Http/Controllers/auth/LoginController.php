<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\SubKategori;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Jenssegers\Agent\Agent;
use App\Models\CodeOtp;
use Laravel\Socialite\Facades\Socialite;
class LoginController extends Controller
{


    public function randomOTP($length=6){
        $str = '';
        $characters=array_merge(range('A','Z'),range('a','z'),range(0,9));
        $max= count($characters)-1;
        for($i=0; $i < $length; $i++){
            $rand=mt_rand(0,$max);
            $str .= $characters[$rand];
        }
        return $str;
    }

    public function login(){
        $kategori = Kategori::all();

        $subkatDrink = SubKategori::where('id_kategori', 1)->get(); // mengambil semua data dari table subkategori
        $subkatFood = SubKategori::where('id_kategori', 2)->get();
        $agent = new Agent();


		if($agent->isDesktop()){
            return view('dekstop.auth.login', compact('kategori','subkatDrink','subkatFood'));

		}else{
            return view('mobile.auth.login', compact('kategori','subkatDrink','subkatFood'));
		}
    }

    public function prosesLogin(Request $request){


        $credentials = $request->validate([
            'email' => ['required', 'email:dns'],

            'password' => ['required'],

        ]);


        if(Auth::attempt($credentials)){
            $request -> session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->with('loginError', 'Login Failed!');
    }

   
    public function OTPreq(Request $request){

        $key = "42fdfe020f770ed01ebc2e66184bcbfb33db1e01a0a9b2ec70c2a41192a7f61e";
        $phone = $request->phone;
        $user = User::where('no_hp',$phone )->first();

        if($user){
            $code = new CodeOtp();
            $code->otp = $this->randomOTP();
            $code->phone = $phone;
            $code->id_user = $user->id;

            $code->save();


            return response()->json([
                'otp'=> $code->otp,
                'phone'=> $phone,
                'code'=> $key
            ]);
        }else{
            return response()->json([
                'error'=>true,
                'message' => 'Nomer tidak terdaftar'
            ]);
        }


    }


    public function UpdatePassOTP(Request $request){
        $this->validate($request, ['otp'=> 'required']);
        $this->validate($request,['password' => 'required']);

        $otpCode = $request->otp;

        $cekOtp = CodeOtp::where('otp', $otpCode)->first();

        if($cekOtp->id_user){
            $user = User::where('id', $cekOtp->id_user)->first();
            $user->password = bcrypt($request->password);

            $user->save();


            return response()->json([
                'otp' => $otpCode,
                'password' => $user->password,
                'status' => 'updated'
            ]);
            session()->flash('success', 'Password has been updated.');
        }else{
            return response()->json([
                'error' => 0,
                'status' => 'faild'
             ]);
            session()->flash('error', 'Password failed to update.');
        }
    }




    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback(Request $request)
    {

            $user_google    = Socialite::driver('google')->stateless()->user();
            $user           = User::where('email', $user_google->getEmail())->first();

            //jika user ada maka langsung di redirect ke halaman home
            //jika user tidak ada maka simpan ke database
            //$user_google menyimpan data google account seperti email, foto, dsb

            if($user != null){
                Auth::login($user, true);
                return redirect()->route('home');
            }else{
                $create = User::Create([
                    'email'             => $user_google->getEmail(),
                    'nama'              => $user_google->getName(),
                    'password'          => 0,

                ]);

                // dd($create);
                Auth::login($create, true);
                return redirect()->route('home');
            }

    }


    public function logout(Request $request) //proses request untuk logout

    {

        Auth::logout(); //authentication logout



        $request->session()->invalidate(); //request di simpan di session



        $request->session()->regenerateToken();



        return redirect('/');

    }

}
