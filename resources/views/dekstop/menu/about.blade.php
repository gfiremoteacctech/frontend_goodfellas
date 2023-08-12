@extends('dekstop.Tamplate.main')
@section('tittel', 'About Goodfellas')

@section('content')

{{--  banner  --}}
<div class="banner-home">
    <div class="img-banner-home">
        <img src="{{ asset('assets/img/banner-utama.jpeg') }}" alt="">
        <div class="ps">
           <div class="card-bg-about">
            <div class="border-card">
                <p class="judul-about">
                    GOODFELLAS
                </p>
                <p class="isi-about">
                    Goodfellas was founded on October 2, 2021. Being one of the first f&b brands in the Griya Fortuna group located in Bintaro sector 7, South Tangerang
                </p>
            </div>
           </div>
        </div>
    </div>
</div>
{{--  end  --}}

{{--  visi-misi  --}}

<div class="container py-5">
    <div class="judul-border">
        <div class="txt-judul">
            <p class="text"> Visi & Misi </p>
        </div>
    </div>
    <div class="row py-5">
        <div class="col-md-6 logo-about">
            <img src="{{ asset('assets/img/LOGO BLACK.png') }}" alt="" srcset="" width="50%">
        </div>
        <div class="col-md-6">
            <p class="txt-about">
                <div class="visi">
                    <b>Visi</b></br>
                    Flavourful. Cozy. Productive</br>
                </div>
                <div class="misi">
                    <b>Misi</b></br>
                    Menjadi tempat favorit yang nyaman dan produktif.</br>
                    Menyediakan hidangan dengan rasa dan bahan yang berkualitas</br>
                    Memberikan layanan yang profesional dan menyenangkan</br>
                </div>
            </p>
        </div>
    </div>


    <div class="judul-border border-h">
        <div class="txt-judul w-txt">
            <p class="text"> Gallery </p>
        </div>
    </div>

    <div class="slider-for">
        <div class="show">
            <img src="{{ asset('assets/img/banner-activity1.png') }}" alt="" srcset="" class="img-fluid">
        </div>
        <div class="show">
            <img src="{{ asset('assets/img/banner-activity2.jpg') }}" alt="" srcset="" class="img-fluid">
        </div>
        {{--  <div class="show">
            <img src="{{ asset('assets/img/Lunch Time.jpg') }}" alt="" srcset="" class="img-fluid">
        </div>
        --}}
        <div class="show">
            <img src="{{ asset('assets/img/interksi1.png') }}" alt="" srcset="" class="img-fluid">
        </div>
        <div class="show">
            <img src="{{ asset('assets/img/interaksi2.png') }}" alt="" srcset="" class="img-fluid">
        </div>
    </div>
    <div class="item-slick py-3 ">
        <div class="row mb-5">
            <div class="slider-nav">
                <div class="col-lg-3" style="width: 144px;">
                    <div class="list-img">
                        <img src="{{ asset('assets/img/banner-activity1.png') }}" alt="" srcset="" >
                    </div>
                </div>
                <div class="col-lg-3" style="width: 144px;">
                    <div class="list-img">
                        <img src="{{ asset('assets/img/banner-activity2.jpg') }}" alt="" srcset="" >
                    </div>
                </div>
                {{--  
                <div class="col-lg-3" style="width: 144px;">
                    <div class="list-img">
                        <img src="{{ asset('assets/img/Lunch Time.jpg') }}" alt="" srcset="" >
                    </div>
                </div>
                --}}
                <div class="col-lg-3" style="width: 144px;">
                    <div class="list-img">
                        <img src="{{ asset('assets/img/interksi1.png') }}" alt="" srcset="">

                    </div>
                </div>
                <div class="col-lg-3" style="width: 144px;">
                    <div class="list-img">
                        <img src="{{ asset('assets/img/interaksi2.png') }}" alt="" srcset="">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="judul-border">
        <div class="txt-judul ">
            <p class="text"> Our Service</p>
        </div>
    </div>

    <div class="row-service">
        <div class="service-card">
            <img src="{{ asset('assets/img/imge-service.png') }}" alt="" srcset="">
            <div class="dsc-service">
                <p class="judul-service">
                    COFFEE BEANS
                </p>
                <p class="isi-service">
                    Sustainably sourced specialty grade coffee by Asvata Roastery
                </p>
            </div>
        </div>
        <div class="service-card">
            <img src="{{ asset('assets/img/img-service.png') }}" alt="" srcset="">
            <div class="img-service">
                <div class="dsc-service">
                    <p class="judul-service">
                        SPECIALTY COFFEE
                    </p>
                    <p class="isi-service">
                        Vast varieties of single origin hand-crafted coffee
                    </p>
                </div>
            </div>
        </div>
        <div class="service-card">
            <img src="{{ asset('assets/img/imge service 3.png') }}" alt="" srcset="">
            <div class="img-service">
                <div class="dsc-service">
                    <p class="judul-service">
                        BREWING METHOD
                    </p>
                    <p class="isi-service">
                        Freshly brewed coffee to ensure the highest quality of brew
                    </p>
                </div>
            </div>
        </div>
        <div class="service-card">
            <img src="{{ asset('assets/img/imge-service 4.png') }}" alt="" srcset="">
            <div class="img-service">
                <div class="dsc-service">
                    <p class="judul-service">
                        VIP ROOM
                    </p>
                    <p class="isi-service">
                        Spacious and clean meeting rooms for better business solutions
                    </p>
                </div>
            </div>
        </div>
        <div class="service-card">
            <img src="{{ asset('assets/img/image-service5.png') }}" alt="" srcset="">
            <div class="img-service">
                <div class="dsc-service">
                    <p class="judul-service">
                        EXPERIENCED BARISTA
                    </p>
                    <p class="isi-service">
                        Highly skilled baristas are here to brew you the best cup of joe
                    </p>
                </div>
            </div>
        </div>
    </div>
    {{--  <div class="row-service js-center">

    </div>  --}}

</div>
{{--  end  --}}

@endsection

@section('scripts')

<script>
    $(document).ready(function(){
        $('.slider-for').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            fade: true,
            asNavFor: '.slider-nav'
          });
          $('.slider-nav').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            asNavFor: '.slider-for',
            dots: true,
            centerMode: true,
            focusOnSelect: true,

          });
    });

</script>
@endsection
