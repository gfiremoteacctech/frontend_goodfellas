@extends('dekstop.Tamplate.main')
@section('tittel','Registration')

@section('content')


<div class="container pd-bottom30" style="padding-top: 128px;">
    @if (session()->has('success'))

    <div class="alert alert-success alert-dismissible fade show" role="alert">

        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

      </div>

    @endif
    @if (session()->has('error'))

    <div class="alert alert-error alert-dismissible fade show" role="alert">

        {{ session('error') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

      </div>

    @endif
    <div class="card-auth">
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
                        @error('password')
                        <small class="text-danger">{{ $message }}</small>
                         @enderror
                    </div>

                    <div class=" pd-top70">
                        <button type="submit" class="buttom-action-login">Registrasi</button>
                    </div>
                    <div class="separator">
                        <div class="line"></div>
                        <div class="text">
                            <a href="{{ '/auth/redirect' }}" type="button" class="btn-action mt-3">
                            {{--  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-google" viewBox="0 0 16 16">
                                <path d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z"></path>
                            </svg>  --}}
                           Google
                            </a>
                        </div>
                    </div>
                    <div class="smal-txt-ection">
                        <small>Alredy Registered?<a href="{{ route('login') }}">Login Now!</a></small>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
