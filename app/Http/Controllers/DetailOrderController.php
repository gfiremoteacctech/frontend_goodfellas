<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\DetailOrder;
use App\Models\Menu;
use App\Models\Vocher;
use App\Models\Tabel;
use App\Models\TaxOrder;
use App\Models\Additional_menu_detail;
use Illuminate\Support\Facades\Auth;
use Session;


class DetailOrderController extends Controller
{
    public function kodePesanan($length=5){
        $str ='';
        $charecters=array_merge(range('A','Z'),range('a','z'));
        $max = count($charecters)-1;
        for($i = 0; $i < $length; $i++){
            $rand = mt_rand(0, $max);
            $str .=$charecters[$rand];
        }
        return $str;
    }


    public function orderDetail( Request $request){

       // $noMeja = Session::get('nomer');
        $id_booking = Session::get('id_booking');
        $code_book = Session::get('code_book');

        if(Auth::check()){
            $userId = Auth::id();
            $rand = $this->kodePesanan();
            $order = New Orders;
            $order->id_user =$userId;
            $order->id_booking =$request->id_booking;
            $order->kode_pemesanan = $rand;
            $order->no_meja = $request->nomer;
            $order->no_hp = $request->no_hp;
            $order->id_status = 1;
            $order->subtotal = $request->subtotal;
            $order->total_order = $request->total;
            $order->save();


            $carts = Session::get('cart');
            $id_order = $order->id;

            foreach($carts as $cart){

                $detail = new DetailOrder;
                $detail->id_order = $id_order;
                $detail->id_menu = $cart['id'];
                $detail->qty = $cart['qty'];
                $detail->harga = $cart['harga'];
                $detail->id_varian = $cart['id_varian'];
                $detail->id_sales_type = 4;
                $detail->catatan = $cart['catatan'];
                $detail->total = $cart['qty'] * str_replace(".", "", $cart['harga']) ;

                // dd($detail);
                        if($detail->save()){
                            if(isset($cart['additional'])){
                                foreach($cart['additional'] as $adds){
                                    $additional = new Additional_menu_detail();
                                    $additional->id_detail_order =$detail->id;
                                    $additional->id_option_additional = $adds['id'];
                                    $additional->save();
                                }
                            }


                        }
            }

            $Tax = $request->taxes;

            foreach($Tax as $taxs ){
                $taxes = new TaxOrder();
                $taxes-> id_order  =  $id_order ;
                $taxes-> id_tax = $taxs['id'];
                $taxes-> total_tax = $taxs['nominal'];
                // dd($taxes);
                $taxes->save();
            }


            Session::forget('cart');
            return response()->json([
                'success' => 1,
                'message' => 'Order di Proses',
                'no_order' => $order->kode_pesanan
                // 'no-tabel' => $order->id_tabel
            ]);

        }else{
            $rand = $this->kodePesanan();
            $order = New Orders;
            $order->kode_pemesanan = $rand;
            $order->no_meja = $request->nomer;
            $order->subtotal = $request->subtotal;
            $order->id_status = 1;
            $order->total_order = $request->total;
            // dd($order);
            // $order->id_user = null;
            $order->save();


            $carts = Session::get('cart');
            $id_order = $order->id;

            foreach($carts as $cart){

                $detail = new DetailOrder;
                $detail->id_order = $id_order;
                $detail->id_menu = $cart['id'];
                $detail->qty = $cart['qty'];
                $detail->harga = $cart['harga'];
                $detail->id_varian = $cart['id_varian'];
                $detail->id_sales_type = 4;
                $detail->catatan = $cart['catatan'];
                $detail->total = $cart['qty'] * str_replace(".", "", $cart['harga']) ;

                // dd($detail);
                        if($detail->save()){
                            if(isset($cart['additional'])){
                                foreach($cart['additional'] as $adds){
                                    $additional = new Additional_menu_detail();
                                    $additional->id_detail_order =$detail->id;
                                    $additional->id_option_additional = $adds['id'];
                                    $additional->save();
                                }
                            }


                        }
            }

            $Tax = $request->taxes;

            foreach($Tax as $taxs ){
                $taxes = new TaxOrder();
                $taxes-> id_order  =  $id_order ;
                $taxes-> id_tax = $taxs['id'];
                $taxes-> total_tax = $taxs['nominal'];
                // dd($taxes);
                $taxes->save();
            }

            Session::forget('cart');
            return response()->json([
                'success' => 1,
                'message' => 'Order di Proses',
                'no_order' => $order->kode_pesanan
                // 'no-tabel' => $order->id_tabel
            ]);
        }

    }
}

