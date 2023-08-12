@extends('mobile.Tamplate.main')
@section('tittel', 'Goodfellas')

@section('content')

{{--  banner  --}}
@include('dekstop.partials.popup-member')
<div class="banner-home">
    <div class="slide">
        <div class="img-banner-home">
            <img src="{{ asset('assets/img/banner-utama.jpeg') }}" alt="">
        </div>
        <div class="img-banner-home">
            <img src="{{ asset('assets/img/banner-activity2.jpg') }}" alt="">

        </div>
        <div class="img-banner-home">
            <img src="{{ asset('assets/img/interaksi2.png') }}" alt="">
            {{--  <div class="motive">
            </div>  --}}
        </div>
    </div>

</div>


{{--  end  --}}


<div class="container py-5">
    <div class="border-header">
        <div class="bst-text-tittel">
            <p>ABOUT US</p>
        </div>
    </div>
    <div class="isi-about">
        <p>Goodfellas is a coffee shop that enhances social interaction culture. Whether you are hanging out with your peers, casual lunch break from work or even a formal business meeting, we’ve got your back. See you at here fellas!</p>
        <a href="{{ route('about') }}" class="btn btn-more-about">Learn More</a>
    </div>
</div>
{{--  end  --}}

{{--  image interaksi  --}}
<div class="container">
    <div class="image-actifitas">
        <div class="image">
            <img src="{{ asset('assets/img/interksi1.png') }}" alt="" srcset="">
        </div>
        <div class="image">
            <img src="{{ asset('assets/img/banner-activity1.png') }}" alt="" srcset="">
        </div>
    </div>
</div>
{{--  end  --}}

{{--  vip room  --}}

<div class="container-fluid pb-5">
    <div class="banner-vip">
        <div class="judul-vip-room">
            <p>VIP ROOM</p>
        </div>
        <div class="des-room">
            <p>Privacy, comfort and delicacy is priceless for important business meetings or memorable events that you share with friends and family. Here at Goodfellas we want you to indulge yourselves at our VIP rooms, Book your experience today starting from IDR 350.000</p>
            <a href="{{ route('vip') }}"><button class="btn btn-view-room" >View Room</button></a>
        </div>
    </div>
</div>

{{--  menu  --}}
<div class="container">
    <div class="menu-home">
        @foreach ($menu as $mn )
        <div class="card-menu">
            <div class="image-card-menu">
                <img src="{{ $mn->image }}" alt="">
            </div>
            <div class="isi-card-menu">
                <p class="titel-menu">{{ $mn->nama_menu }}</p>
                <p class="dsc-menu">{{ $mn->deskripsi }}</p>
            </div>
            <a href="{{ url('/menu-detail') }}/{{ $mn->slug }}"><button class="btn btn-card-home">more</button></a>
        </div>
        @endforeach

    </div>
</div>
{{--  end  --}}



{{--  place  --}}
<div class="container pb-5">
    <div class="place">
        <div class="isi-place">
            <div class="border-header">
                <div class="bst-text-tittel">
                    <p>Our Location</p>
                </div>
            </div>
            {{--  <p class="judul-place">Our Location</p>  --}}
            <div class="mapouter" style="height: 200px;">
                <div class="gmap_canvas" style="height: 200px;">
                    <iframe class="gmap_iframe" style="height: 200px!important;" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=Kebayoran Arcade 5, Blok F5 No. 19, Bintaro Sektor VII, Pd. Pucung, Kec. Pd. Aren, Kota Tangerang Selatan, Banten 152292880 Broadway, New York&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                    <a href="https://embedmapgenerator.com/">embed google maps in website</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(()=>{
        $('.popup-container').css('display','none');

        if(window.localStorage.popsession){
            const now = new Date().getTime();
            const last = parseInt(window.localStorage.popsession);
            if(now - last > 5 * 1000 *60 * 60){
                e.stopPropagation();
                $('.popup-container').removeAttr('style');
            }else{
                $('.popup-container').css('display','none');
            }
        }else{
            console.log('pop session off');
            $('.popup-container').removeAttr('style');
            {{--  e.preventDefault();
            e.stopPropagation();  --}}
        }

        $('.popup-container .close').on('click', function(){
            $('.popup-container').css('display','none');
            window.localStorage.popsession = new Date().getTime();
        })
    });

    $('.slide').slick({
        dots: false,
        infinite: true,
        speed: 300,
        fade: true,
        cssEase: 'linear',
        autoplay: true
      });
</script>
@stop
