
@extends('dekstop.Tamplate.main')
@section('tittel','Login Now')

@section('content')


<div class="container pd-bottom30" style="padding-top: 128px;">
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

        <div class="image-card" style="height: 656px;">
            <img src="{{ asset('assets/img/reset pas.png') }}" alt="" style="height: 662px;">
        </div>
        <div class="form-auth">
            <div class="form">
                <form action="{{ route('reset-proses') }}" method="post">
                    @csrf

                    <div class="input-form">
                        <label for="E-mail" class="label">E-mail Account</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" id="first-name-icon" autofocus required>

                        @error('email')
                        <small class="text-danger">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="input-form">
                        <label for="Password" class="label">Password</label>
                        <input type="Password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" id="first-name-icon" autofocus required>

                    </div>

                    <div class=" pd-top70">
                        <button type="submit" class="buttom-action-login">Reset</button>
                    </div>
                    <div class="smal-txt-ection">
                        <small>Alredy Registered?<a href="{{ route('Login') }}">Login Now!</a></small>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
