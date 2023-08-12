@extends('mobile.Tamplate.main')
@section('tittel','Menu')
@section('content')

<div class="banner-home">
    <div class="img-home">
        <img src="{{ asset('assets/img/banner baru.png') }}" class="img-fluid " alt="...">
        <div class="container">
            <div class="text-menu-banner">
                <div class="text-header">
                    <p class="txt-banner">
                        Feel blessed
                        And
                        Feel productivity</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid ">
    <div class="container py-4">
        <div class="hdr">
            <div class="row pt-3 mt-2">
                <div class="col-md-4 mb-3">
                    <form action="{{ url('/menu/kat',$judulkat->kategori_nama) }}">
                        <div class="form-group" style="display: flex; flex-flow: nowrap; width: 100%; ">
                            <select class="form-control"  name="filter" aria-label="Default select example">
                                <option value="" selected>Select Category Menu</option>
                                @foreach ($sub_kat as $sub)
                                    @if(old('sub_kategori') == $sub->id)
                                        <option value="{{ $sub->id }}" selected>
                                            {{ $sub -> sub_kategori}}
                                        </option>
                                    @else
                                   <option value="{{ $sub->id }}" >
                                        {{ $sub -> sub_kategori}}
                                    </option>
                                    @endif
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-dark">Filter</button>
                        </div>
                    </form>

                </div>
                <div class="col-md-3 ms-auto">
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


  
    <div class="container mt-2 ">
        @foreach ($subkat as $sub )
        <div class="judul2 mt-1" id="{{ $sub->id }}">
            <p>{{ $sub->sub_kategori }}</p>
            <a class="link-more" href="{{ url('/menu/sub')}}/{{ $sub->slug }}" style="color: black; text-decoration:none;">
                More <i class="bi bi-arrow-right"></i>
            </a>

        </div>
        <div class="menu mb-3">
            @foreach ($sub->menu as $menu )
        
            <div class="card-menu">
        
                <a href="{{ url('/menu-detail') }}/{{ $menu->slug }}">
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
       
        @endforeach
    </div>





</div>

@endsection
