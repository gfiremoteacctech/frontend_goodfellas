@extends('dekstop.Tamplate.main')
@section('tittel','Dashboard-Profile')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/dekstop-profile.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/dekstop.responsif.css') }}">

@endsection
@section('content')
<div class="header-dashboard">
    <div class="image-bg">
        <img src="{{ asset('assets/img/bg-profile.png') }}" alt="">
    </div>
    <div class="profile">
        <div class="img-profile">
            @if(Auth()->user()->image == null)
            <img src="{{ asset('assets/img/user-profile.png') }}" alt="">
            @else
            <img src="profile-image/{{Auth()->user()->id}}/{{Auth()->user()->image}}" alt="">
            @endif
        </div>
        <div class="nama">
            Hai,{{Auth()->user()->nama}}
        </div>
        <div class="point">
            <img src="{{ asset('assets/img/coins 1.png') }}" alt="" class="icon">
            <div class="points">{{ $point }} point</div>
        </div>
        <div class="link-halaman">
            Home/Dashboard
        </div>
    </div>
</div>
<div class="page-content">
    <div class="panel-halaman">
        <div class="list-panel">
            <div class="box-panel" target="panel1" order="1">Dashboard</div>
            <div class="box-panel" target="panel2" order="2">Wishlist</div>
            <div class="box-panel" target="panel3" order="3">History Order</div>
            <div class="box-panel" target="panel4" order="4">History Reservation</div>
            <form action="{{ route('logout') }}" method="post">@csrf<button type="submit" class="box-panel"> Logout</button></form>
            <div class="box-panel forget-pass" target="panel5" order="5">  Reset Password</div>
        </div>
    </div>

    <div class="tab-panel">
        <div class="panel" data-panel="panel1" panel-order="1" style="display: block">
            <div class="update-profile">
                <div class="headline-name">Hai, {{Auth()->user()->nama}}. this profile page</div>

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
                                <label for="name" class="form-label">Your Phone Number</label>

                                <input type="number" class="form-control @error('no_hp') is-invalid @enderror " id="no_hp" name="no_hp" value="{{Auth()->user()->no_hp}}">

                                @error('no_hp')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <div class="col-md-6 mt-3">
                                <label for="email" class="form-label">Email</label>

                                <input type="email" class="form-control @error('email') is-invalid @enderror " id="email" name="email" value="{{Auth()->user()->email}}">

                                @error('email')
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


                            <div class="col-md mt-5">
                                <button class="btn btn-save-change" type="submit"> Save Change</button>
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

           <div class="list-history">
            @foreach ($Orderhistory as $order )
                @foreach ($order->detail as $details )
                <div class="card-history">
                    <div class="isi-order">
                        <div class="image-order">
                            @if ($details->menu->image > 0)
                            <img src="{{$details->menu->image}}" alt="">
                            @else
                            <img src="{{ asset('assets/img/Group 15.png') }}" alt="" srcset="" class="img-fluid">
                            @endif
                            {{--  <img src="{{url('assets/img/menu/'.$details->manu->image)  }}" alt="">  --}}
                        </div>
                        <div class="detail-order">
                            <span class="text-order">
                                {{ $details->created_at }}
                             </span>
                            <div class="nama-menu-history">{{ $details->menu->nama_menu }}</div>
                            <span class="text-order">
                               Qty : {{ $details->qty }}
                            </span>
                            <span class="text-order">
                              Total: {{number_format( $details->total, 0, '.',',') }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach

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

                            </div>
                        </div>
                    </div>
                    {{--  @endforeach  --}}

                @endforeach

            </div>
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
                <button type="submit" class="buttom-action-login send-otp">Send OTP Code</button>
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
                <button type="submit" class="buttom-action-login new-password">Update</button>
            </div>
        </div>
    </div>

</div>

<div class="modal-popup notify" style="position: fixed;top: 157px; display:none;">
    <div class="pesan" style="height: 176px;">
        <p class="text-popup">
            Your profile data is incomplete, please complete your data for redeem Point.
        </p>
        <div class="btn-action" style="justify-content: center;">
            <div class="close">
                Close
            </div>
        </div>
    </div>
</div>

@stop

@section('scripts')
<script>
    var otp = $('.input-code-otp').hide();
    var popup = $('.modal-popup').hide();
    @if (! Auth()->user()->nama || !Auth()->user()->no_hp || !Auth()->user()->email )
        $('.modal-popup.notify').show();
    @else
        $('.modal-popup.notify').hide();

    @endif
    $('.box-panel').on('click', function(e) {
        var target = $(this).attr('target');
        $('.box-panel').removeClass('active');
        $(this).addClass('active');

        $('.panel').hide();
        console.log();
        $(`.panel[data-panel="${target}"]`).show();
    })

    $(()=>{
        $('.btn-action').on('click',function(e){
            e.preventDefault()
            e.stopPropagation()
            var button = $('.modal-popup').hide();
        });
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
