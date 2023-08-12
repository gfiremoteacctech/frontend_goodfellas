@extends('mobile.Tamplate.main')
@section('tittel', 'Detail Gift')

@section('content')
<div class="container-fluid">
    <div class="container">
        <div class="header-part">
            <div class="tittle-part">
                <p class="txt-tittle">Detail Gift</p>
            </div>
            <div class="point-user-rwd">
                <div class="text">Point</div>
                <div class="txt-poin">: @auth {{ $point }} @else 0 @endauth pts</div>
            </div>
        </div>
        <div class="part-detail">
            <div class="image-detail">
                <img src="{{ $vocher->image }}" alt="">
            </div>
            <div class="text-detail">
                <p class="name-gitf">{{ $vocher->nama_vocher }}</p>
                <p class="deskrip-gift">{{ $vocher->detail }}</p>
            </div>
            <span class="txt">Terms & condition apply</span>
            <div class="line"></div>
            <div class="total-point" point="{{ $vocher->point_reward}}" style="justify-content: ">
                {{ $vocher->point_reward }}
            </div>
            @if ($point <  $vocher->point_reward)
            <div class="action-cekout" hidden>
                <div class="cekout">Claim Vocher</div>
            </div>
            @else
            <div class="action-cekout">
                <div class="cekout">Claim Vocher</div>
            </div>
            @endif


            <form class="claim" action="{{route('claim')}}" method="post" >
                @csrf
                <input type="hidden" name= "id_vocher" value="{{ $vocher->id }}">
                <input type="hidden" name= "point" value="{{ $vocher->point_reward }}">
            </form>
        </div>
    </div>
</div>
@stop

@section('scripts')

<script>
    $(()=>{
        $('.action-cekout').on('click', function(){
            $('.claim').submit();
        });
    })
</script>
@stop
