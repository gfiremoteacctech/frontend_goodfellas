@extends('dekstop.Tamplate.main')
@section('tittel', 'Your Cart')

@section('content')

<div class="container-fluid bg-dark text-center">
    <p class="header-cart">Your Orders</p>
</div>


<div class="container-fluid py-1">
    <div class="creatdetail">
        <div class="point-user">
            <span class="text-point">
                <p class="txt">Point</p>
                <img src="{{ asset('assets/img/coins 1.png') }}" alt="" class="icon">
                <div class="point">{{ $point }}</div>
            </span>
            <div class="point-Aktif">
                @if (! Auth()->user()->nama || !Auth()->user()->no_hp || !Auth()->user()->email )
                <input type="checkbox" id="swbtn" class="toggle" value="{{ $point }}" disabled>
                @else
                <input type="checkbox" id="swbtn" class="toggle" value="{{ $point }}">
                @endif
            </div>
        </div>
        <div class="row py-4 mx-4">
            <div class="col-md-4 mb-3">
                <label for="no_hp" class="form-label">No. Table</label>
                <input type="text" class="form-control @error('no_meja') is-invalid @enderror " name="no_meja" id="nomer" value=" {{ $noMeja}}" disabled>
                <input type="text" class="form-control @error('id_booking') is-invalid @enderror " name="id_booking" id="id_booking" value=" {{ $id_booking}}" hidden disabled>
            </div>
            <div class="col-md-4 ">
                <label for="no_hp" class="form-label">Your Whatsapp Number</label>
                <input type="text" class="form-control @error('no_hp') is-invalid @enderror " id="no_hp" name="no_hp" value="@if(Auth::check()){{Auth()->user()->no_hp}}@else {{ old('no_hp') }} @endif" placeholder="your whatsapp number">

                @error('no_hp')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            {{--  <div class="col-md-2">
                <button type="submit" class="btn btn-dark"> Add </button>
            </div>  --}}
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
                    @foreach ($carts as $cart )
                    <tr class="item-menu">
                        <td>
                            <div class="product-order">
                                <img src="{{  $cart['image'] }}" alt="" srcset="" >
                                <p class="nama-menu-tabel">{{ $cart['nama_menu'] }}</p>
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
                            $totalharga = $cart['qty'] * $cart['harga'];
                        @endphp
                        <td class="subtotal">
                            <p>{{number_format( $totalharga, 0, ',','.')}}</p>
                        </td>
                        <td><div class="hapus" data-id="{{ $cart['id'] }}" style="cursor: pointer"><img src="{{ asset('assets/img/trash.png') }}" alt="" srcset="" ></div></td>
                    </tr>
                    @endforeach
                    @endif

                </table>
            </div>

            <div class="col-md-4">
                <div class="card-subtot">
                    <div class="card-isi">
                        {{--  @php
                            $nomer_tabel = 0;
                            $nomer_tabel = $no_tabel['nomer'];
                        @endphp  --}}
                        <div class="header-card">
                            {{--  <p class="header-tabel" style="font-size: 22px">Number Table</p>  --}}
                            <p class="no-table" id="notabel"></p>
                        </div>
                        <div class="total-order">
                            <h2> Total Orders</h2>
                            <div class="subtotal">
                                <p class="header-tabel">Subtotal</p>
                                <p class="no-table subT">{{number_format( $subtotal, 0, '.','.') }}</p>
                            </div>
                            <div class="subtotal">
                                <p class="header-tabel">Point -</p>
                                <p class="no-table point">0</p>
                            </div>
                            <div style="border-bottom: 1px solid;"></div>
                            @php
                                $total = 0;
                                $total = $subtotal;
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
        @if (! Auth()->user()->nama || !Auth()->user()->no_hp || !Auth()->user()->email )
        $('.modal-popup.notify').show();
        @endif

        $('.btn-action .close').on('click', function(){
            $('.modal-popup.notify').hide();
        });

        $('.point-Aktif .toggle').on('change', function(e){
            var state = $(this).prop('checked');
            var val = $(this).val();
            if(state){
              var point=  $('.subtotal .point').text(val);
              var targetSub = $('.subtotal .subT').text();
              var Subtotal= targetSub.split('.').join('');

              var grandTotal =   parseInt(Subtotal) - parseInt(point.text());
              console.log(point, Subtotal, grandTotal);
              $('.subtotal .grand-total').text(grandTotal);

            }else{
                var point= $('.subtotal .point').text('0');
                var targetSub = $('.subtotal .subT').text();
                var Subtotal= targetSub.split('.').join('');

                var grandTotal =   parseInt(Subtotal) - parseInt(point.text());
                console.log(point, Subtotal, grandTotal);
                $('.subtotal .grand-total').text(grandTotal);
            }
        });

        $('.item-menu').on('click', '.hapus', function(e){
            var id = $(this).attr('data-id');

            var $elmentcart = $(this).parents('.item-menu');

            var konfirmasi = confirm('yakin ingin menghapus dari keranjang?');

            if(konfirmasi){
                deleteFromCart(id, $elmentcart);
            }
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
    });

    $(()=>{

        $('.creatdetail').on('click','.creatorder',function(e){

            orderDetail();


        })


        function orderDetail(){

            var tabel= $('input#nomer').val();
            var nomer_hp= $('input#no_hp').val();
            var id_book= $('input#id_booking').val();
            var targetSub = $('.subtotal .grand-total').text();
            var Subtotal= targetSub.split('.').join('');

            console.log(tabel);

            var postData ={
                _token: "{{ csrf_token() }}",

                nomer   : tabel,
                no_hp   : nomer_hp,
                id_booking: id_book,
                subtotal: Subtotal,
            }
            var url = "{{ route('orderDetail') }}"

            $.post(url,postData).done(function(data){
                    console.log(data);
                    alert('Pesanan kamu sedang kami proses mohon menunggu');
                    location.reload();
            }).fail(function(err){
                    console.log(err);
                    alert('Nomer Tabel Atau Nomer WhatsApp Kamu Belum Diisi');
            })
        }

    })


</script>
@endsection
