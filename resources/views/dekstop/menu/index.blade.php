@extends('dekstop.Tamplate.main')
@section('tittel', 'Goodfellas')

@section('content')

@include('dekstop.partials.popup-member')
{{--  banner  --}}
{{--  <div class="container-fluid">  --}}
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
               
            </div>
        </div>

    </div>

{{--  </div>  --}}
{{--  end  --}}

{{--  flayer  --}}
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
        <div class="image-ak1">
            <img src="{{ asset('assets/img/interksi1.png') }}" alt="" srcset="">
        </div>
        <div class="image-ak1">
            <img src="{{ asset('assets/img/banner-activity1.png') }}" alt="" srcset="">
        </div>
    </div>
</div>
{{--  end  --}}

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
                <a href="{{ url('/menu-detail') }}/{{ $mn->slug }}"><button class="btn btn-card-home">more</button></a>
            </div>
        </div>
        @endforeach

    </div>
</div>
{{--  end  --}}

{{--  vip room  --}}

<div class="container">
    <div class="banner-vip">
        <div class="judul-vip-room">
            <p>VIP ROOM</p>
        </div>
        <div class="des-room">
            <p>Privacy, comfort and delicacy is priceless for important business meetings or memorable events that you share with friends and family. Here at Goodfellas we want you to indulge yourselves at our VIP rooms, Book your experience today starting from IDR 350.000</p>
            <a href="{{ route('vip') }}"><button class="btn btn-view-room">View Room</button></a>
        </div>
    </div>
</div>

{{--  place  --}}
<div class="container">
    <div class="place">
        <div class="isi-place">
            <div class="border-header">
                <div class="bst-text-tittel">
                    <p>Our Location</p>
                </div>
            </div>
            {{--  <p class="judul-place">Our Location</p>  --}}
            <div class="mapouter">
                <div class="gmap_canvas" >
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.928457501473!2d106.70877351409209!3d-6.273137963153895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fbb45c2d9b61%3A0x66b72c293ffa0a13!2sGoodfellas%20Coffee%20Bintaro!5e0!3m2!1sen!2sus!4v1680145384007!5m2!1sen!2sus" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
        slidesToShow: 1,
        infinite: true,
        speed: 400,
        fade: true,
        cssEase: 'linear',
        autoplay: true
      });
</script>
@stop
