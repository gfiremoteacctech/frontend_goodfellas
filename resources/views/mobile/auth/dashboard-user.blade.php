@extends('mobile.Tamplate.main')
@section('tittel','Dashboard-Profile')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/mobile-profile.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/tablet.css') }}">


@endsection
@section('content')
@include('mobile.auth.header')
<div class="page-content">
    <div class="panel-halaman">
        <div class="list-panel">
            <div class="box-panel" target="panel1" order="1">My Profile</div>
            <div class="box-panel" target="panel2" order="2">Wishlist</div>
            <div class="box-panel" target="panel3" order="3">Order</div>
            <div class="box-panel" target="panel4" order="4">Reservation</div>
            <div class="box-panel" target="panel5" order="5">Vocher</div>
        </div>
    </div>

    <div class="tab-panel">
        <div class="panel" data-panel="panel1" panel-order="1" style="display: block;">
            <div class="update-profile">
                <div class="headline-name">Hai,{{Auth()->user()->nama}}. this profile page</div>

                <div class="form">
                    <div class="contact">
                        <form action="{{ route('profile.update', (Auth()->user()->id)) }}" method="post" class="row" enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-6 ">
                                <label for="name" class="form-label">Your Name</label>

                                <input type="text" class="form-control @error('nama') is-invalid @enderror " id="nama" name="nama" value="{{Auth()->user()->nama}}">

                                @error('nama')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <div class="col-md-6 ">
                                <label for="email" class="form-label">Email</label>

                                <input type="email" class="form-control @error('email') is-invalid @enderror " id="email" name="email" value="{{Auth()->user()->email}}">

                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 ">
                                <label for="no_hp" class="form-label">Phone Number</label>

                                <input type="text" class="form-control @error('no_hp') is-invalid @enderror " id="no_hp" name="no_hp" value="{{Auth()->user()->no_hp}}">

                                @error('no_hp')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="col-md-6 mt-3">
                                <label for="Phone" class="form-label">image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" value="{{Auth()->user()->image}}">
                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="col-md-6 mt-5">
                                <button class="btn btn-send" type="submit"> Save Change</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel" data-panel="panel2" panel-order="2">
            Wishlist
        </div>
        <div class="panel" data-panel="panel3" panel-order="3">
            History Order
            <div class="list-history">
                @foreach ($Orderhistory as $order )

                    <div class="card-history">
                        <div class="isi-order">

                            <div class="detail-order">
                                <span class="text-order">
                                    {{ $order->created_at }}
                                 </span>
                                <div class="nama-menu">{{ $order->kode_pemesanan }}</div>

                                <span class="text-order">
                                  Total : {{number_format( $order->subtotal, 0, '.','.') }}
                                </span>

                                <div class="detail-order-btn" xid="{{ $order->id }}">Detail Order</div>
                            </div>
                        </div>
                    </div>
                    {{--  @endforeach  --}}

                @endforeach

            </div>
        </div>
        <div class="panel" data-panel="panel4" panel-order="4">
            <div class="list-history">
            @foreach ($booking_history as $booking )
                    {{--  @foreach ($booking->room as $details )  --}}
                    <div class="card-history">
                        <div class="isi-order">
                            <div class="image-order">
                                @if ($booking->room->image > 0)
                                <img src="{{$booking->room->image }}" alt="">
                                @else
                                <img src="{{ asset('assets/img/Group 15.png') }}" alt="" srcset="" class="img-fluid">
                                @endif
                                {{--  <img src="{{url('assets/img/menu/'.$details->manu->image)  }}" alt="">  --}}
                            </div>
                            <div class="detail-order">

                                <div class="nama-menu-history">{{$booking->room->type_room }}</div>
                                <span class="text-order">
                                    {{ $booking->tanggal_booking }}
                                 </span>
                                 <span class="text-order">
                                    Jam : {{ $booking->jam_booking }}:00
                                 </span>
                                 <span class="text-order">

                                 </span>
                                {{--  <span class="text-order">
                                  Total:  {{ $booking->total }}
                                </span>  --}}
                            </div>
                        </div>
                    </div>
                    {{--  @endforeach  --}}

                @endforeach

            </div>
        </div>
        <div class="panel" data-panel="panel5" panel-order="5">
            <div class="content-vocher">
                <div class="part-item">
                    @foreach ($vocher as $item )
                    {{--  <a href="{{ route('QR',($item->id)) }}">  --}}
                        <div class="itm-vocher" idx="{{$item->id}}">
                            <div class="itm-img">
                                <img src="{{ $item->vocher->image }}" alt="">
                            </div>
                            <div class="txt-itm">
                                <p class="name-itm">{{ $item->vocher->nama_vocher }}</p>
                                <p class="name-itm">{{ $item->flag }}</p>
                            </div>
                        </div>
                    {{--  </a>  --}}
                    @endforeach
                </div>
            </div>
        </div>
    </div>


</div>

<div class="pop-up-qr" style="display: none">
    <div class="page-pop-up">
        <div class="heder-close">
            <p class="close">X</p>
        </div>
        <div class="barcode">

        </div>
    </div>
</div>

<div class="pop-up-detail-order" style="display:none">
    <div class="page-pop-up">
        <div class="heder-close">
            <p class="close">X</p>
        </div>
        <div class="detail-content">
            {{--  <div class="layoute-bill">
                <div class="section-bill">
                    <div class="content-bill">
                        <div class="header-bill">
                            <img src="{{ asset('asset/assets/image/LOGO BLACK.png') }}" alt="" class="logo">
                            <div class="name-store">Goodfellas Coffe Bintaro</div>
                            <div class="addres-store">Kebayoran Arcade 5 Blok F5 No. 19, Bintaro Sektor 7, Kota Tangerang Selatan, Banten, 15224</div>
                            <div class="phone-store"> +62 85847575713</div>
                        </div>
                        <div class="body-bill">
                            <div class="head-bill">
                                <div class="order-data">
                                    <div class="txt-order-dt">{{ $order->created_at }}</div>
                                    <div class="txt-order-dt"></div>
                                </div>
                                <div class="order-data">
                                    <div class="txt-order-dt">Receipt Number</div>
                                    <div class="txt-order-dt">{{ $order->kode_pemesanan }}</div>
                                </div>
                                <div class="order-data">
                                    <div class="txt-order-dt">Collected By</div>
                                    <div class="txt-order-dt">{{ $order->admin->nama }}</div>
                                </div>
                            </div>
                            @php
                                $total_dis = 0;
                            @endphp
                            <div class="detail-order">
                                @foreach ($detail as $k =>  $cart )
                                <div class="part-itm">
                                    @php
                                    $totalHarga = 0;
                                    $discountTotal = 0;
                                    $total_sub= 0;
                                    $total = 0;

                                    $discountTotal =  $totalDis ;
                                    $float_dis = $discountTotal / 100;
                                    $totalHarga = $cart['qty'] * $cart['harga'] ;
                                    $subtotalDisCount =  $totalHarga * $float_dis;
                                    $total =  $totalHarga - $subtotalDisCount;
                                    $total_sub += $total;
                                    @endphp
                                    <div class="itms-order">
                                        <div class="name-itms">{{ $cart->menu->nama_menu }}</div>
                                        <div class="qty-itm">{{ $cart->qty }}</div>
                                        <div class="total-prc">{{number_format(  $totalHarga, 0, ',','.')}}</div>
                                    </div>
                                    <div class="detail-itm">
                                        @if(!@empty($cart['id_varian ']))
                                        <small class="option varian-op">{{ $cart['id_varian ']->varian->nama }}</small>
                                        @else
                                        @endif

                                        @foreach($cart->AddOptional_order as $adds)

                                            @if(!@empty( $adds ))

                                                <small class="option add-op" id_adds="">
                                                    {{ $adds->optional_Add->name }} - {{ $adds->optional_Add->harga }}
                                                </small>

                                            @else
                                            @endif

                                        @endforeach


                                        @if(!@empty($cart['id_sales_type']))
                                        <small class="option status-order" idx="{{ $cart['id_sales_type'] }}">
                                            {{ $cart->salesType->name }}
                                        </small>
                                        @else
                                        @endif

                                        @foreach($cart ->Discount_menu_order as $discounts)
                                            @php
                                                $totalDis = 0;
                                                $totalDis =+ $discounts->discount->rate_dis;
                                            @endphp
                                        @if(!@empty($totalDis))
                                            @php
                                                $nominalDis = 0;
                                                $Dis = $totalDis /100 ;
                                                $nominalDis = str_replace(".", "", $totalHarga) * $Dis ;
                                                $total_dis +=  $nominalDis;
                                                // dd($total_dis);
                                            @endphp
                                        <small class="option status-order" dis="{{ $totalDis }}">Discount - {{ number_format( $nominalDis, 0, ',','.') }}</small>
                                        @else
                                        @endif
                                        @endforeach

                                        @if(!@empty($cart['catatan']))
                                        <small class="option status-order">{{ $cart['catatan'] }}</small>
                                        @else
                                        @endif
                                    </div>
                                </div>
                                @endforeach

                            </div>
                        </div>
                        <div class="footer-bill">
                            <div class="footer-sub-total">
                                <div class="total">
                                    @php
                                        $sub_total = 0;
                                        $sub_total = $subtotal - $total_dis;
                                    @endphp
                                    <div class="txt-total subtotal">Subtotal:</div>
                                    <div class="txt-price-total subtotal">Rp.{{number_format( $sub_total, 0, '.','.') }}</div>
                                </div>

                                    @php
                                        $totalTax = 0;
                                    @endphp
                                @foreach ($taxs as $tax )
                                    @php
                                        $nominalTax = 0;
                                        $desimalTax = $tax->tax_rate / 100;
                                        $nominalTax = str_replace(".", "", $sub_total) * $desimalTax;
                                        $totalTax += $nominalTax;
                                    @endphp
                                <div class="total taxes" idx= "{{ $tax-> id }}">
                                    <div class="txt-total service-change">{{ $tax->nama }} <p class="presentage">{{ $tax->tax_rate }} %</p>:</div>
                                    <div class="txt-price-total nominal-tax" style="color: grey;font-size: 11px;">Rp.{{ number_format( $nominalTax, 0, '.','.') }}</div>
                                </div>

                                @endforeach

                                @php
                                    $total = 0;
                                    $total = $sub_total + $totalTax;
                                @endphp

                                <div class="total">
                                    <div class="txt-total total">Total:</div>
                                    <div class="txt-price-total total" data-total="{{ $total }}">Rp.{{ number_format( $total, 0, '.','.') }}</div>
                                </div>
                                <div class="cash">
                                    <div class="txt-cash">{{ $order->payment->nama }}</div>
                                    <div class="cash-nominal">Rp. {{ number_format( $order->cash, 0, ',','.') }}</div>
                                </div>
                                <div class="cash">
                                    <div class="txt-cash">Change</div>
                                    <div class="cash-nominal">Rp. {{ number_format( $order->change_, 0, ',','.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>  --}}
        </div>
    </div>
</div>

<div class="modal-popup ">

    <div class="pesan">
        <div class="header-close" style="position: relative;margin-left: auto; cursor: pointer;">X</div>
        <div class="input-phone">
            <div class="input-form">
                <label for="phone" class="label">Your Phone Number</label>
                <input type="number" name="email" class="form-control @error('phone') is-invalid @enderror phone" placeholder="registered phone number" id="first-name-icon" autofocus required>

                @error('phone')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class=" pd-top70">
                <button type="submit" class="buttom btn-action send-otp">Send OTP Code</button>
            </div>
        </div>
        <div class="input-code-otp">
            <div class="input-form">
                <label for="Code" class="label">OTP Code</label>
                <input type="text" name="otp" class="form-control @error('otp') is-invalid @enderror otp" placeholder="Your Otp Code" id="first-name-icon" autofocus required>

                @error('otp')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class="input-form">
                <label for="Password" class="label">Password</label>
                <input type="Password" name="password" class="form-control @error('password') is-invalid @enderror password" placeholder="New Password" id="first-name-icon" autofocus required>
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                 @enderror
            </div>
            <div class=" pd-top70">
                <button type="submit" class="buttom btn-action new-password">Update</button>
            </div>
        </div>
    </div>

</div>

<div class="modal-popup-notify"  style="">
    <div class="pesan" style="height: 176px;">
        <p class="text-popup">
            Your profile data is incomplete, please complete your data for redem points.
        </p>
        <div class="btn-action">Oke</div>
    </div>

</div>
@stop

@section('scripts')
<script>
    $(()=>{

        $('.list-panel').slick({
            dots: false,
            infinite: false,
            speed: false,
            arrows: false,
            slidesToShow: 4,
            slidesToScroll: 1,
          });

          $('.menu-setting-profile').on('click', function(){
                $(this).find('.drop-menu').slideToggle("fast");
          });

            $('.modal-popup-notify .btn-action').on('click', function(){
                $('.modal-popup-notify').hide();
            });

            $('.itm-vocher').on('click', function(){
                var id = $(this).attr('idx');
                qrCodeVocher(id);
            });

            $('.close').on('click', function(){
                var $code = $('.pop-up-qr .barcode');
                $code.find('.codeQR').remove();
                $('.pop-up-qr').hide();
            })

    });


    @if (! Auth()->user()->nama || !Auth()->user()->no_hp || !Auth()->user()->email )
    $('.modal-popup-notify').show();
    @else
    $('.modal-popup-notify').hide();
    @endif

    $('.box-panel').on('click', function(e) {
        var target = $(this).attr('target');
        $('.box-panel').removeClass('active');
        $(this).addClass('active');

        $('.panel').hide();
        console.log();
        $(`.panel[data-panel="${target}"]`).show();
    })

    function qrCodeVocher(idx){
        let URL ="{{ route('QR', '') }}"+"/"+idx;
        $.get(URL,  function(result){
            $('.pop-up-qr').show();
            $(result).appendTo('.pop-up-qr .barcode');
        }).fail(function(result){
            console.log(result);
        });
    }

    $('.detail-order-btn').on('click', function(){
        var id = $(this).attr('xid');
        DetailOrder(id);
    });
    function DetailOrder(idx){
        let URL ="{{ route('Detail-order', '') }}"+"/"+idx;
        $.get(URL,  function(result){
            $('.pop-up-detail-order').show();
            $(result).appendTo('.pop-up-detail-order .detail-content');
        }).fail(function(result){
            console.log(result);
        });
    }

    var otp = $('.input-code-otp').hide();
        var popup = $('.modal-popup').hide();

        $(()=>{
            $('.forget-pass').on('click', function(e){
                popup.show();
            });
            $('.header-close').on('click', function(e){
                popup.hide();
            })

            $('.send-otp').on('click', function(){
                var phone = $('.input-phone input.phone').val();
                console.log(phone);

                $.ajax({
                    url : "{{ route('otp.req') }}",
                    data : {
                        phone : phone,
                        _token : "{{ csrf_token() }}"
                    },
                    method : 'POST',
                    type: 'json',
                    success : function(e){
                        if(e.error){
                            alert('your phone is not registered')
                        }else{
                            var konfirmasi = confirm('send code OTP now?');
                            if(konfirmasi){
                                alert('Code sent successfully');
                                    //sendCode(e.code, e.otp , phone);
                                otp.show();
                                $('.input-phone').hide();
                            }
                        }
                    }, done: function(){
                        console.log('done?')
                    }
                }).fail(function(err){
                    console.log(err);

                })
            })


            $('.new-password').on('click', function(){
                var code = $('input.otp').val();
                var password = $('.input-code-otp input[name="password"].password').val();

                console.log(password, code);

                $.ajax({
                    url : "{{ route('update.password') }}",
                    data: {
                        otp: code,
                        password : password,
                        _token : "{{ csrf_token() }}"
                    },
                    method : 'POST',
                    type : 'json',
                    success: function(e){
                        if(e.error){
                            alert('Code OTP not registered');
                        }else{
                            alert('Password has been successfully updated');
                        }
                    }, done: function(){
                        console.log('done?');
                    }
                }).fail(function(err){
                    console.log(err);
                })
            })
        })



        function sendCode(key, otp, phone){
            var message = `Hai Sobat Goodfellas! JANGAN BERI kode ini ke siapa pun. WASPADA PENIPUAN! MASUK KE AKUN dengan kode verifikasi (OTP) ${otp}`

            if(phone[0] === '0'){
                phone = '62' + phone.substr(1);
            }else if(phone[0] === '+'){
                phone = phone.substr(1);
            }else if(phone[0] === '6' && phone[1] === '2'){
                phone = phone
            }else{
                phone = '62' + phone;
            }

            $.ajax({
                crossDomain: true,
                url: 'https://sendtalk-api.taptalk.io/api/v1/message/send_whatsapp',
                headers:{
                    'API-Key': key
                },
                data:JSON.stringify({
                    phone: phone,
                    messageType: 'otp',
                    body: message,
                }),
                method: 'POST',
                type: 'json',
                success: function(e){
                    console.log(e);
                    console.log('success send otp')
                },
                done: function(){

                }
            }).fail(function(data){
                console.log(data);
            });
        }
</script>
@stop
