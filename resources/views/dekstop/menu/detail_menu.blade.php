@extends('dekstop.Tamplate.main')
@section('tittel','Detail Menu')
@section('content')

<div class="container-fluid" style="padding-top: 105px;">
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-6 image-center">
                @if (isset($detail_menu->image) )
                <div class="img-detail">
                    <img src="{{ $detail_menu->image }}" alt="">
                </div>
                @else
                <div class="img-detail">
                    <img src="{{ asset('assets/img/Group 15.png') }}" alt="">
                </div>

                @endif
            </div>
            <div class="col-md-6">
                <div class="detail-isi">
                    <div class="border-name">
                        <div class="nama-menu">
                            <p>{{ $detail_menu->nama_menu }}</p>
                        </div>
                    </div>

                    <div class="dsc">
                        <p>Description</p>
                        <p class="font-des" >{{ $detail_menu->deskripsi }}</p>
                    </div>
                    <div class="harga">
                        <p>Price :  {{ $detail_menu->harga }}</p>

                        <div class="wrap-num-product flex-c-m ">
                            <div class="btn-num-product-down  bg-col1  cl3 flex-c-m">
                                <i class="bi bi-dash"></i>
                            </div>

                            <input class="mtext-104 cl3 txt-center num-product" type="number" name="num-product" min=0 value=1 max=100 >

                            <div class="btn-num-product-up bg-col1  cl3 flex-c-m">
                                <i class="bi bi-plus"></i>
                            </div>

                        </div>

                        <div class="button-ord text-end">
                            <button  style="font-weight: 600" type="submit" data-id="{{ $detail_menu->id }}" class="btn btn-light order-now"> Order Now </button>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
    {{--  <div class="detail">



    </div>  --}}
</div>

<div class="container-fluid mt-4">
    <div class="container mb-3">
        <div class="border-header">
            <div class="bst-text-tittel">
                <p>Best Menu</p>
                <small style="font-size: 20px;font-weight: 500;">The best menu for you</small>
            </div>
        </div>
        {{--  <h3>Best Menu Promo</h3>  --}}
    </div>
    <div class="container mt-5">
        <div class="menu">
            @foreach ($menu as $mn)

            <div class="card-menu">

                <a href="{{ url('/menu-detail') }}/{{ $mn->slug }}">
                    <div class="product-menu">
                        <div class="img-menu">
                            <!--<div class="promo">{{ $mn->promo }}%</div>-->

                            @if ($mn->image > 0)
                            <img src="{{ $mn->image }}" alt="" srcset="" class="img-fluid">
                            @else
                            <img src="{{ asset('assets/img/Group 15.png') }}" alt="" srcset="" class="img-fluid">
                            @endif
                            <div class="tittel-menu">
                                <p class="footer-name">{{ $mn->nama_menu }}</p>
                                <p class="footer-harga">Rp. {{ $mn->harga }}</p>
                            </div>
                        </div>


                    </div>
                </a>
            </div>

            @endforeach
            </div>
    </div>
    <div class="container text-center py-5">
        <a href="{{ route('all') }}">
            <button class="btn btn-menu" type="button">Our Menu</button>
        </a>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(()=>{
        console.log('start');
        $('.order-now').on('click',function(e){
            var amt =$('.num-product').val();
            var id = $(this).attr('data-id');

            addcart(id,amt)
        })

        function addcart(id, amt){
            var postData ={
                _token : "{{ csrf_token() }}",
                id : id,
                qty : parseInt(amt)
            }

            $.post('{{ route('add.cart') }}', postData).done(function(data){
                if(data.success === 0){
                    alert(data.message);
                }else{
                    $(this).attr('data-notify', data['count']);
                    location.reload();
                }
            }).fail(function(data){
                console.log('error', data);
            });
        }
    })


</script>
@endsection

