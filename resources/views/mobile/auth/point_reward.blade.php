@extends('mobile.Tamplate.main')
@section('tittel', 'Point Reward')

@section('content')
<div class="container-fluid">
    <div class="container">
        <div class="header-part">
            <div class="tittle-part">
                <p class="txt-tittle">Gift Catalogue</p>
            </div>
            <div class="point-user-rwd">
                <div class="text">Point</div>
                <div class="txt-poin">: @auth {{ $point }} @else 0 @endauth  pts</div>
            </div>

        </div>
        <div class="container-part-card">
            <div class="part-card-gitf">
                @foreach ($vocher_gift as $gift )
                <a href="{{ route('detail-gift', ($gift->slug_vocher)) }}" class="detail-card">
                    <div class="card-gift">
                        <div class="img-card">
                            <img src="{{ $gift->image }}" alt="">
                        </div>
                        <div class="name-card">
                            <p class="txt-name">{{ $gift->nama_vocher }}</p>
                            <small class="txt-point-buy">{{ $gift->point_reward }}pts</small>
                        </div>
                    </div>
                </a>
                @endforeach



            </div>
        </div>
    </div>
</div>
@stop
