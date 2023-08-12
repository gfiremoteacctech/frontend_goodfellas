@extends('dekstop.Tamplate.main')
@section('tittel','All Menu')
@section('content')

{{--  header banner  --}}
<div class="container-fluid">
    <div class="banner-home">
        <div class="img-banner-home">
            <img src="{{ asset('assets/img/banner baru.png') }}" class="img-fluid " alt="...">
            <div class="container">
                <div class="hero-text">
                    <div class="text-header">
                        <p class="txt-banner">Feel blessed
                            And
                            Feel productivity</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{--  end  --}}

{{--  menu All  --}}

<div class="container-fluid py-5">
    <div class="container">
        <div class="hdr">
            <div class="row py-4">
                <div class="col-md-4">
                    <form action="/All-Menu">
                        <div class="form-group" style="display: flex; flex-flow: nowrap; width: 100%; ">
                            <select class="form-control"  name="filter" aria-label="Default select example">
                                <option value="" selected>Select Category Menu</option>
                                @foreach ($subkat as $sub)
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
                    <form action="/All-Menu">
                        <div class="form-group">
                            <input type="text" class="form-control" name="search" id="search" placeholder="search menu...">
                            {{--  <button type="submit" class="btn btn-dark">cari</button>  --}}
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            @foreach ($menu as $mn )
            <div class="col-md-6 col-lg-3 col-sm-12">
                <a href="{{ url('/menu-detail') }}/{{ $mn->slug }}">
                    <div class="product-menu">
                        @if ($mn->image > 0 )

                        <img src="{{ $mn->image }}" alt="" srcset="" class="img-fluid">
                            
                        @else

                        <img src="{{ asset('assets/img/Group 15.png') }}" alt="" class="img-fluid">

                        @endif
                        <!--<div class="promo"><p>{{ $mn->promo }}%</p> </div>-->
                        <div class="tittel-menu">
                            <p class="footer-name">{{ $mn->nama_menu }}<i class="bi bi-hand-thumbs-up"></i></p>
                            <p class="footer-harga">Rp. {{ $mn->harga }}</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>


    </div>
    <div class="d-flex justify-content-center py-4">
       {{-- {{ $menu->links() }} --}} 
    </div>
</div>
{{--  end  --}}

@endsection
