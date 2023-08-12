@extends('mobile.Tamplate.main')
@section('tittel','Menu')

@section('content')

    <div class="banner-home">
        <div class="img-home">
            <img src="{{ asset('assets/img/banner baru.png') }}" class="img-fluid " alt="...">
            <div class="container">
                <div class="text-menu-banner">
                    <div class="text-header">
                        <p class="txt-banner">Feel blessed
                            And
                            Feel productivity</p>
                    </div>
                </div>
            </div>
        </div>
    </div>



<div class="container py-5 ">
    <div class="container">
        <div class="hdr">
            <div class="row ">
                <div class="col-md-3 ms-auto mb-2">
                    <form action="/menu/search">
                        <div class="form-group">
                            <input type="text" class="form-control" name="search" id="search" placeholder="search menu...">
                            {{--  <button type="submit" class="btn btn-dark">cari</button>  --}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="judul2">
        <p>{{$judul->sub_kategori }} </p>
    </div>

<div class="menu">
    @foreach ($menusub as $menu)

    <div class="card-menu">

        <a href="{{ url('/menu-detail') }}/{{ $menu->slug}}">
            <div class="product-menu">
                <div class="img-menu">
                    <!--<div class="promo">{{ $menu->promo }}%</div>-->

                    @if ($menu->image > 0)
                    <img src="{{ $menu->image }}" alt="" srcset="" class="img-fluid">
                    @else
                    <img src="{{ asset('assets/img/Group 15.png') }}" alt="" srcset="" class="img-fluid">
                    @endif
                    <div class="tittel-menu">
                        <p class="footer-name">{{ $menu->nama_menu }}</p>
                        <p class="footer-harga">Rp. {{ $menu->harga }}</p>
                    </div>
                </div>


            </div>
        </a>
    </div>

    @endforeach
</div>


</div>

@endsection
