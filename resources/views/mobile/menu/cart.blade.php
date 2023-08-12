@extends('mobile.Tamplate.main')
@section('tittel', 'Your Cart')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/mobile-cart.css') }}">

@endsection
@section('content')

<div class="container-fluid bg-dark text-center">
    <p class="header-cart">Your Orders</p>
</div>


<div class="container-fluid py-1">
    <div class="creatdetail">

        <div class="row py-4 mx-4">
            <div class="col-md-4 mb-3">
                <label for="no_hp" class="form-label">No. Table</label>
                @if(!empty($id_booking ))
                 <input type="text" class="form-control @error('no_meja') is-invalid @enderror " name="no_meja" id="nomer" value="{{ $vip->room->type_room }}" disabled >
                @else
                 <input type="text" class="form-control @error('no_meja') is-invalid @enderror " name="no_meja" id="nomer" value="02" disabled >
                @endif

                <input type="text" class="form-control @error('id_booking') is-invalid @enderror " name="id_booking" id="id_booking" value=" {{ $id_booking}}" hidden disabled>
            </div>
                @auth
                    <div class="col-md-4 ">
                        <label for="no_hp" class="form-label">Your Whatsapp Number</label>
                        <input type="text" class="form-control @error('no_hp') is-invalid @enderror " id="no_hp" name="no_hp" value="@if(Auth::check()){{Auth()->user()->no_hp}}@else {{ old('no_hp') }} @endif" placeholder="your whatsapp number">

                        @error('no_hp')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                   @else
               @endauth
        </div>
        <div class="row mx-3">
            <div class="col-md-8">
                <table id="customers" class="tabel-cart">
                    <tr>
                    <th class="produk">Product</th>
                    <th>Price</th>
                    <th>QTY</th>
                    <th>Subtotal</th>
                    <th></th>
                    </tr>

                    @if ($carts  === null)
                        <div class="container"><h2>Kamu belum ada pesanan</h2></div>
                    @else
                    @foreach ($carts as $k => $cart )
                    <tr class="item-menu">
                        <td>
                            <div class="product-order">
                                <img src="{{  $cart['image'] }}" alt="" srcset="" >
                                <p class="nama-menu-tabel">{{ $cart['nama_menu'] }}</p>

                                @if( $cart['additional'] == null)
                                @else
                                @foreach ($cart['additional'] as $adds )
                                    <p class="option" idx="{{ $adds['id'] }}">{{ $adds['nama'] }}</p>
                                @endforeach
                                @endif

                                <p class="variasi" idx=" @if(( $cart['id_varian']) == null) 0 @else{{ $cart['id_varian']}}@endif">
                                    @if( $cart['nama_var'] == null ) @else
                                    {{ $cart['nama_var'] }}
                                    @endif
                                </p>
                                <p class="catatan">note : {{ $cart['catatan'] }}</p>
                            </div>
                        </td>

                        <td class="harga">
                            <p>{{ $cart['harga'] }}</p>
                        </td>
                        <td class="qty">
                            <p>{{ $cart['qty'] }}</p>
                        </td>
                        @php
                            $totalharga = 0;
                            $totalharga = $cart['qty'] * str_replace(".", "", $cart['harga']);
                        @endphp
                        <td class="subtotal">
                            <p>{{number_format( $totalharga, 0, ',','.')}}</p>
                        </td>
                        <td><div class="hapus" data-id="{{ $k }}" style="cursor: pointer"><img src="{{ asset('assets/img/trash.png') }}" alt="" srcset="" ></div></td>
                    </tr>
                    @endforeach
                    @endif

                </table>
            </div>

            <div class="col-md-4">
                <div class="card-subtot">
                    <div class="card-isi">

                        <div class="header-card">

                            <p class="no-table" id="notabel"></p>
                        </div>
                        <div class="total-order">
                            <h2> Total Orders</h2>
                            <div class="subtotal">
                                <p class="header-tabel">Subtotal</p>
                                <p class="no-table subT">{{number_format( $subtotal, 0, '.','.') }}</p>
                            </div>

                            @php
                            $totalTax = 0;
                            @endphp
                            @foreach ($Tax as $taxs )
                                @php
                                    $nominalTax = 0;
                                    $desimalTax = $taxs->tax_rate / 100;
                                    $nominalTax = str_replace(".", "", $subtotal) * $desimalTax;
                                    $totalTax += $nominalTax;
                                @endphp
                            <div class="subtotal taxes" idx="{{ $taxs['id'] }}">
                                <div class="taxs">
                                    <p class="nama-tax">{{ $taxs->nama }}</p>
                                    <p class="rate-tax">{{ $taxs->tax_rate }} %</p>
                                </div>
                                <p class="no-table nominal-tax">{{number_format( $nominalTax, 0, '.','.') }}</p>
                            </div>
                            @endforeach

                            <div style="border-bottom: 1px solid;"></div>
                            @php
                                $total = 0;
                                $total = $subtotal + $totalTax;
                            @endphp
                            <div class="subtotal">
                                <p class="header-tabel">Grand Total</p>
                                <p class="no-table grand-total">{{ number_format( $total, 0, '.','.') }}</p>
                            </div>
                            <button class="btn btn-dark-order creatorder" type"button">Order</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>


</div>

<div class="modal-popup notify" style="position: fixed;top: 157px; display:none;">
    <div class="pesan" style="height: 176px;">
        <p class="text-popup">
            Your profile data is incomplete, please complete your data for redeem Point.
        </p>
        <div class="btn-action" style="justify-content: center;">
            <div class="close">
                Close
            </div>
        </div>
    </div>

</div>


@endsection


@section('scripts')

<script>

    $(()=>{

        @auth
            @if (! Auth()->user()->nama || !Auth()->user()->no_hp || !Auth()->user()->email )
            $('.modal-popup.notify').show();
            @endif
        @endauth


        $('.btn-action .close').on('click', function(){
            $('.modal-popup.notify').hide();
        });

        $('.item-menu').on('click', '.hapus', function(e){
            var id = $(this).attr('data-id');

            var $elmentcart = $(this).parents('.item-menu');

            var konfirmasi = confirm('Are you sure you want to remove from cart?');

            if(konfirmasi){
                deleteFromCart(id, $elmentcart);
            }
        });

        $('.creatdetail').on('click','.creatorder',function(e){
            orderDetail();
        })


        function deleteFromCart(id, $elm){
            var postData = {
                _token : "{{ csrf_token() }}",
                id : id,
            }

            $.post('{{ route('delete.cart') }}', postData).done(function(data){
                if(data.success === 0 ){
                    alert(data.message);
                }else{
                    $(this).attr('data-notify',data['count']);
                    $elm.remove();
                    location.reload();
                }
            }).fail(function(data){
                console.log('error',data);
            });
        }

         function orderDetail(){

            var tabel= $('input#nomer').val();
            var nomer_hp= $('input#no_hp').val();
            var id_book= $('input#id_booking').val();
            var targetSub = $('.subtotal .grand-total').text();
            var Subtotal= targetSub.split('.').join('');
            var total = $('.no-table.grand-total').text();
            total = total.replace('.', '');

            var taxes = []

            $('.taxes').each(function(){
                var $taxBox = $(this);
                var id = $taxBox.attr('idx');
                var nominal = $taxBox.find('.nominal-tax').text();
                var taxObj = {"id": id, "nominal": nominal};
                taxes.push(taxObj)
            })

            console.log(tabel);

            var postData ={
                _token: "{{ csrf_token() }}",
                nomer   : tabel,
                no_hp   : nomer_hp,
                id_booking: id_book,
                subtotal: Subtotal,
                taxes:taxes,
                total : total,
            }
            var url = "{{ route('orderDetail') }}"

            $.post(url,postData).done(function(data){
                    console.log(data);
                    alert('Your order is being processed, please confirm with the barista');
                    location.reload();
            }).fail(function(err){
                    console.log(err);
                    alert('Your table number or WhatsApp number has not been filled in');
            })
        }
    });

   

</script>
@endsection
