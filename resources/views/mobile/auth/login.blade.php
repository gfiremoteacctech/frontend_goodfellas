@extends('mobile.Tamplate.main')
@section('tittel','Login Now')

@section('content')


<div class="container pd-30 ">
    @if (session()->has('Success'))

    <div class="alert alert-success alert-dismissible fade show" role="alert">

        {{ session('Success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

      </div>

    @endif



    @if (session()->has('loginError'))

    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        {{ session('loginError') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

      </div>

    @endif

    <div class="card-auth">

        <div class="image-card">
            <img src="{{ asset('assets/img/header Login.png') }}" alt="">
        </div>
        <div class="form-auth">
            <div class="form">
                <form action="{{ route('Login-proses') }}" method="post">
                    @csrf

                    <div class="input-form">
                        <label for="E-mail" class="label">E-mail</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" id="first-name-icon" autofocus required>

                        @error('email')
                        <small class="text-danger">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="input-form">
                        <label for="Password" class="label">Password</label>
                        <input type="Password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" id="first-name-icon" autofocus required>

                    </div>

                    <div class="button-action ">
                        <button type="submit" class="buttom btn-action">Login</button>
                    </div>
                    <div class="separator">
                        <div class="line"></div>
                        <div class="text">
                            <a href="{{ '/auth/redirect' }}" type="button" class="btn-action mt-3">
                             <img src="{{ asset('assets/img/logo-google.png') }}" alt="" class="google">
                            Login with Google 
                            </a>
                        </div>
                    </div>
                    <div class="smal-txt-action">
                        <a href="#" class="forget-pass">Forgot Password</a>
                        <p>Not Registered?<a href="{{ route('registrasi') }}">Register Now!</a></p>
                    </div>
                </form>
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
@endsection

@section('scripts')

    <script>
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
