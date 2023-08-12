@extends('mobile.Tamplate.main')
@section('tittel','Registration')

@section('content')


<div class="container pd-30">
    <div class="card-auth" >
        <div class="image-card">
            <img src="{{ asset('assets/img/regist.png') }}" alt="">
        </div>
        <div class="form-auth">
            <div class="form">
                <form action="{{ route('post.regis') }}" method="post">
                    @csrf
                    <div class="input-form">
                        <label for="Your Name" class="label">Your Name</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Your Name" id="first-name-icon" autofocus required>

                        @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                         @enderror
                    </div>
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
                        <button type="submit" class="buttom btn-action">Registrasi</button>
                    </div>
                    <div class="smal-txt-action">
                        <small>Alredy Registered?<a href="{{ route('login') }}">Login Now!</a></small>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
