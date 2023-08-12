@extends('dekstop.Tamplate.main')
@section('tittel', 'VIP Room')

@section('content')


<div class="banner-home">
    <div class="img-banner-vip">
        <div class="container">
            <div class="hero-text hero-txt-widht mr-top-hero left33">
                <div class="br-top-thint text-header ">
                    <p class="fw-400 ls27 txt-banner txt-widht ft-size-txt-banner">VIP ROOM</p>
                </div>

            </div>
            <div class="des-banner">
                <p >Spacious and clean meeting rooms for better business solutions</p>
            </div>
        </div>
    </div>
</div>


<div class="container py-5">
    <div class="judul-border border-h-145">
        <div class="txt-judul w-txt-363">
            <p class="text ft-size-txt-banner"> Our Room</p>
        </div>
    </div>

    <div class="vip-room py-5">
        @foreach ($room as $rm )
            <div class="card-room">
                <div class="img-room">
                    <img src="{{ $rm->image}}" alt="">
                    <div class="isi-card-room">
                        <div class="border-thint">
                            <p class="card-title-room">{{ $rm->type_room }}</p>
                        </div>
                        <p class="card-text-room"> Desc:</p>

                        <p class="card-text-room"> {{ $rm->deskripsi }}</p>
                        @auth
                        <a href="{{ url('/vip-room') }}/{{ $rm->slug_room }}" class="btn-card-room">Reservation Now</a>

                        @else
                        <a href="{{ route('login') }}" class="btn-card-room">Reservation Now</a>

                        @endauth
                    </div>
                </div>
            </div>
        @endforeach


        </div>

</div>
@endsection
