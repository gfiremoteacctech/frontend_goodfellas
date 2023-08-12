@extends('mobile.Tamplate.main')
@section('tittel','Detail Menu')
@section('content')

<div class="container-fluid">
    <div class="container">
        <div class="menu-detail">
            <div class="image-detail">
                @if (isset($detail->image) )
                <div class="img-detail">
                    <img src="{{ $detail->image }}" alt="">
                </div>
                @else
                <div class="img-detail">
                    <img src="{{ asset('assets/img/Group 15.png') }}" alt="">
                </div>

                @endif

            </div>
            <div class="detail">
                <div class="detail-isi">
                    <div class="border-name">
                        <div class="nama-menu">
                            <p>{{ $detail->nama_menu }}</p>
                        </div>
                    </div>

                    <div class="dsc">
                        <p>Description</p>
                        <p class="font-des" >{{ $detail->deskripsi }}</p>
                    </div>
                    <div class="harga">
                        <p >Price :</p>
                        <p class="price-menu" nilai="{{ str_replace(".", "", $detail->harga)  }} "> {{ $detail->harga }}</p>

                        <div class="varian-menu">
                            @foreach ($variasi  as $var )
                            <div class="varian" id_var="{{ $var->id }}">
                                <p class="nama-var"> {{ $var->nama }}</p>
                                <small class="harga-varian">{{ $var->harga }}</small>
                              </div>
                            @endforeach
                        </div>
                        <div class="btn-act-additional">
                            @if($detail ->id_group_modifier == null)

                            @else
                            <div class="addtional-option">
                                <div class="btn-add"> + Additional</div>
                                <span class="option" id=""></span>
                            </div>
                            @endif

                            <div class="add-note">
                                <div class="btn-add"> + Catatan</div>
                            </div>

                        </div>

                        <div class="action-order">
                            <div class="wrap-num-product flex-c-m " style="gap: 10px">
                                <div class="btn-num-product-down  bg-col1  cl3 flex-c-m">
                                    <i class="bi bi-dash"></i>
                                </div>

                                <input class="mtext-104 cl3 txt-center num-product" type="number" name="num-product" min=0 value=1 max=100 >

                                <div class="btn-num-product-up bg-col1  cl3 flex-c-m">
                                    <i class="bi bi-plus"></i>
                                </div>

                            </div>

                             <div class="button-ord text-end">
                                <button  style="font-weight: 600" type="submit" data-id="{{ $detail->id }}" class="btn btn-light order-now"> Order Now </button>
                            </div>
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
            @foreach ($menu as $mn )
            <div class="card-menu">
                <a href="{{ url('/menu-detail') }}/{{ $mn->slug }}">
                    <div class="product-menu">
                        <div class="img-menu">
                            <!--<div class="promo">{{ $mn->promo }}%</div>-->
                            <img src="{{ $mn->image }}" alt="" srcset="" class="img-fluid">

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


<div class="pop-up additional">
    <div class="content-add">
        <div class="header-pop">
            <p class="header-pop">
                Additional Option | Select multiple
            </p>
            <p class="close-pop">X</p>
        </div>
        <div class="content-option">
            @foreach ($additional as $add )
            <div class="option-additional" idx="{{ $add->id }}">
                <p class="name-option">{{ $add->name }}</p>
                <div class="harga-option">{{ $add->harga }}</div>
            </div>
            @endforeach


        </div>
    </div>
</div>
<div class="pop-up catatan">
    <div class="content-add">
        <div class="header-pop">
            <p class="header-pop">
                Tambah Catatan
            </p>
            <p class="close-pop">X</p>
        </div>
        <div class="content-option">
           <textarea class="catatan-menu-order" name="" id="" cols="10" rows="3"></textarea>
        </div>
        <div class="btn-catatan-selesai">
            <div class="btn-add"> Simpan</div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(()=>{


        console.log('start');
        $('.order-now').on('click',function(e){

            var id = $(this).attr('data-id');

            addcart(id)
        })



        $('.pop-up.additional').hide();
        $('.pop-up.catatan').hide();

        $('.addtional-option').on('click', function(){
            $('.pop-up.additional').show();
        })
        $('.add-note').on('click', function(){
            $('.pop-up.catatan').show();
        })
        $('.pop-up.additional .close-pop').on('click', function(){
            $('.pop-up.additional').hide();
        })
        $('.pop-up.catatan .close-pop').on('click', function(){
            $('.pop-up.catatan').hide();
        })
        $('.pop-up.catatan .btn-catatan-selesai').on('click', function(){
            alert('your notes are saved');
            $('.pop-up.catatan').hide();
        })

        $('.varian-menu .varian').on('click', function(){
            var $elm =$(this).addClass('aktif');
            var harga = $elm.find('.harga-varian').text();
            var nilai = harga.replace(/\./g, '');
            var $price = $('.harga p.price-menu');
            $price.text(harga).attr('nilai', nilai);

        });

        $('body').on('click', '.pop-up.additional .option-additional',function(){
            var $elm = $(this).addClass('aktif');
            var idx = $elm.attr('idx');

            var $additional = $('.option-additional.aktif');
            var Adds = [];
            $additional.each(function(){
                var $boxAdd = $(this);
                var id = $boxAdd.attr('idx');
                var harga = $boxAdd.find('.harga-option').text();
                var nama = $boxAdd.find('.name-option').text();
                var objAdds = {
                    'id': id,
                    'nama': nama,
                    'harga' : harga
                };

                Adds.push(objAdds);
            });

            var totalHarga = 0;
            for (var i = 0; i < Adds.length; i++) {
                var harga = Adds[i].harga;
                harga = harga.replace(/\./g, '');
                totalHarga += parseInt(harga)
            }

            var target_harga = $('.harga p.price-menu').attr('nilai');
            var $price_tar = $('.harga p.price-menu');

            var jumlah = parseInt(target_harga) + parseInt(totalHarga) ;
            var hasil = jumlah.toLocaleString('id-ID');
            var atribut = hasil.replace(/\./g, '');

            $price_tar.text(hasil);


            console.log(jumlah, $price_tar)



        }).on('click','.option-additional.aktif', function(){
            var $elm = $(this).removeClass('aktif');
            var idx = $elm.attr('idx');
           // let harga = $elm.find('.harga-option').text();
           // harga = harga.replace(/\./g, '');

            var $additional = $('.option-additional.aktif');
            var Adds = [];
            $additional.each(function(){
                var $boxAdd = $(this);
                var id = $boxAdd.attr('idx');
                var harga = $boxAdd.find('.harga-option').text();
                var nama = $boxAdd.find('.name-option').text();
                var objAdds = {
                    'id': id,
                    'nama': nama,
                    'harga' : harga
                };

                Adds.push(objAdds);
            });

            var totalHarga = 0;
            for (var i = 0; i < Adds.length; i++) {
                var harga = Adds[i].harga;
                harga = harga.replace(/\./g, '');
                totalHarga += parseInt(harga)
            }

            var target_harga = $('.harga p.price-menu').attr('nilai');
            var $price_tar = $('.harga p.price-menu');

            var jumlah = parseInt(target_harga) + parseInt(totalHarga) ;
            var hasil = jumlah.toLocaleString('id-ID');
            var atribut = hasil.replace(/\./g, '');

            $price_tar.text(hasil);
        })


         function addcart(id){
            var amt =$('.num-product').val();
            var hargamenu = $('.price-menu').text();
            var id_variasi = $('.varian-menu .varian.aktif').attr('id_var');
            var $additional = $('.option-additional.aktif');
            var nama_var = $('.varian-menu .varian.aktif .nama-var').text();
            var nama_option =$('.addtional-option .option').text();
            var catatan =$('textarea.catatan-menu-order').val();

            var Adds =[];

             $additional.each(function(){
                var $boxAdd = $(this);
                var id = $boxAdd.attr('idx');
                var name = $boxAdd.find('.name-option').text();
                var harga = $boxAdd.find('.harga-option').text();
                var objAdds = {
                    'id': id,
                    'nama' : name,
                    'harga' : harga
                };
                Adds.push(objAdds);
            });

            var totalHarga = 0;
            for (var i = 0; i < Adds.length; i++) {
                var harga = Adds[i].harga;
                harga = harga.replace(/\./g, '');
                totalHarga += parseInt(harga)
            }

            hargamenu = hargamenu.replace('.', '');

            var hargaTotal = parseInt(hargamenu) + parseInt(totalHarga);



            var postData ={
                _token : "{{ csrf_token() }}",
                id : id,
                qty : parseInt(amt),
                harga: hargamenu,
                id_varian: id_variasi,
                nama_var : nama_var,
                additional: Adds,
                catatan: catatan

            }
            console.log(postData);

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
@stop

