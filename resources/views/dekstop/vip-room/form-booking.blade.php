@extends('dekstop.Tamplate.main')
@section('tittel', 'VIP Room')

@section('content')

<div class="banner-home">
    <div class="img-banner-room">
    <img src="{{ $room->image }}" alt="">
        <div class="container">
            <div class="hero-text hero-txt-widht left33">
                <div class="br-top-thint text-header ">
                    <p class="fw-800 ls13 txt-banner txt-widht ft-size-txt-banner">{{ $room->type_room }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-3 panel-container">
    <div class="tab-navigation" style="display: none;">
        <div class="tab" target-panel="panel1" order="1"> Panel 1 </div>
        <div class="tab" target-panel="panel2" order="2"> Panel 2 </div>
    </div>
    <div class="panel active" data-panel="panel1" panel-order="1">
        <div class="condition">
            <div class="bst-text-tittel w-text-623" style=" line-height: 1; font-weight: 600;">
                <p>Booking Room Conditions</p>
            </div>
            @foreach ($typeHarga as $harga)
            <ul>
                <li>Duration {{ $harga->durasi }}</li>
                <li>Price {{ $harga->harga }}</li>
            </ul>
            @endforeach
            <div class="bst-text-tittel w-text-623" style=" line-height: 1; font-weight: 600;">
                <p>Payment Terms</p>
            </div>
            <ul style="color:red">
                <li>Payment via Transfer: <p style="font-weight: 600">BCA 2777101001 a.n Vincentius octaviandi</p> </li>
                <li>Make payments via transfer with a minimum deposit of
                    @if($room->type_room == 'Type Room 1')
                    Rp. 360,000
                    @else
                    Rp. 240,000
                    @endif

                </li>
                <li>Upload proof of payment on the Booking Form</li>
            </ul>

            <div class="panel-navigation-row">
                <div class="next"> Lanjut -> </div>
            </div>
        </div>
    </div>
    <div class="panel" data-panel="panel2" panel-order="2">
        <div class="border-header mb-5">
            <div class="bst-text-tittel w-text-623" style=" line-height: 1;">
                <p>Form Booking Room</p>
                <small style="font-size: 20px;font-weight: 500;">Fill in the room booking form completely</small></br>
                <small style="font-size: 18px;font-weight: 500;line-height: 33px;color: red;">
                    Make payments via transfer with a minimum deposit of
                    @if($room->type_room == 'Type Room 1')
                    Rp. 360,000
                    @else
                    Rp. 240,000
                    @endif
                </small>
            </div>

        </div>

        <div class="card-form py-3">
            <form action="{{ route('booking-request',$room->id) }}" method="post" class="row" enctype="multipart/form-data">
                @csrf
                <div class="col-md-6 ">
                    <label for="name" class="form-label">Your Name</label>
                    @auth
                    <input type="text" class="form-control @error('id_user') is-invalid @enderror " placeholder="Your Name" id="name" name="id_user" value="{{ $user->nama }}" disabled required>
                     @else
                    <input type="text" class="form-control @error('id_user') is-invalid @enderror " id="name" name="id_user" disabled>
                    @endauth
                    @error('id_user')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>
                <div class="col-md-6 ">
                    <label for="email" class="form-label">Email</label>
                    @auth
                    <input type="email" class="form-control @error('id_user') is-invalid @enderror " id="email" name="id_user" value="{{ $user->email }}" disabled required>
                    @else
                    <input type="email" class="form-control @error('id_user') is-invalid @enderror " id="email" name="id_user" disabled>
                    @endauth
                    @error('id_user')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 ">
                    <label for="no_hp" class="form-label">Phone Number</label>
                    @auth
                    <input type="text" class="form-control @error('id_user') is-invalid @enderror " id="email" name="id_user" value="{{ $user->no_hp }}" disabled required>
                    @else
                    <input type="text" class="form-control @error('id_user') is-invalid @enderror " id="email" name="id_user" disabled>
                    @endauth
                    @error('id_user')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mt-3">
                    <label for="Type Room" class="form-label">Type Room</label>
                    <input type="text" class="form-control @error('id_room') is-invalid @enderror" name="id_room" id="room" value="{{ $room->type_room }}" disabled>
                    @error('id_room')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mt-3">
                    <label for="Phone" class="form-label">Booking Date</label>
                    <input type="date" class="form-control @error('tanggal_booking') is-invalid @enderror" id="tanggal_booking" name="tanggal_booking">
                    @error('tanggal_booking')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mt-3">
                    <label for="Phone" class="form-label">Duration</label>
                    <select class="form-select type" name="type_time" id="type_time" aria-label="Default select example" disabled>
                        <option selected>Duration</option>
                        <option value="3 Hour">3 Hour</option>
                        <option value="8 Hour">8 Hour</option>

                    </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label for="Phone" class="form-label">Booking Hour</label>
                    <select class="form-select jam" name="jam_booking" id="jam_booking" aria-label="Default select example" disabled>
                        <option selected>Select Hour</option>


                    </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran </label>
                    <input type="file" class="form-control @error('bukti_pembayaran') is-invalid @enderror" id="bukti_pembayaran" name="bukti_pembayaran" disabled required>
                    @error('bukti_pembayaran')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 mt-5">
                    <button class="btn btn-send " id="pop-up" type="submit" disabled> Send Form </button>

                    <a href="" class="order" style="display:none">
                        <div class="order-menu">Order Menu</div>
                    </a>
                </div>

            </form>

            <div class="panel-navigation-row">
                <div class="back"> <- Kembali </div>

            </div>
        </div>
    </div>



</div>


    <div class="modal-popup code" style="display:block">
        <div class="pesan">
            <p class="text-popup">
                Thank you for making a room booking.
            </p>
            <p class="text-popup">
                capture this pop up, show it to the cashier
            </p>
            <div class="image-cek">
                <img src="{{ asset('assets/img/cek.png') }}" alt="">
            </div>

            <p class="text-popup">
                @if(isset($kode->kode_boking))
                Your booking code <p style="font-weight: 600">{{ session('Success') }}</p>

                @endif

            </p>
            <div class="btn-action">
                @if(isset($kode->kode_boking))
                <a href="{{ route('menu.booking-room').'?nomer='.$room->type_room.'&id_booking='.$kode->id.'&code_book='.session('Success')  }}">
                    <div class="btn-order">
                        Order Menu
                    </div>
                </a>
                @endif

                <div class="close">
                    Close
                </div>
            </div>
        </div>

    </div>


    <div class="modal-popup notify" style="position: fixed;top: 56px;padding: 70px 366px; display:none;">
        <div class="pesan" style="height: 176px;">
            <p class="text-popup">
                Your profile data is incomplete, please complete your data for booking room VIP.
            </p>
            <div class="btn-action">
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

        $('.modal-popup.code').hide();

        @if (session()->has('Success'))

            $('.modal-popup.code').show();
            $('.order').show();
        @endif

        $('.tab').on('click', function(e){
            var target = $(this).attr('target-panel'); // ambil target panel yang mau di aktifkan
            //semua tab navigation di nonaktifkan baru kemudian yang diklik di bedakan
            $('.tab').removeClass('active');
            $(this).addClass('active');

            // sembunyikan semua panel lalu yang sesuai dengan tab navigation baru dimunculkan
            $('.panel').hide();
            $(`.panel[data-panel="${target}"]`).show();
        })

        $('.next').on('click', function(e){
            var $panel = $(this).parents('.panel');
            var order = $panel.attr('panel-order');
            order = parseInt(order) + 1;

            $(`.tab[order="${order}"]`).click();
        })

        $('.back').on('click', function(e){
            var $panel = $(this).parents('.panel');
            var order = $panel.attr('panel-order');
            order = parseInt(order) - 1;
            $(`.tab[order="${order}"]`).click();

        })

         $('#tanggal_booking').on('change', function(e){
            $('#type_time').removeAttr('disabled');

        })

        $('#type_time').on('change', function(e){
            $('#jam_booking').removeAttr('disabled');
            CekjamKosong();
        })


        $('#jam_booking').on('change', function(e){
            $('#bukti_pembayaran').removeAttr('disabled');

        });
        @if (! Auth()->user()->nama || !Auth()->user()->no_hp || !Auth()->user()->email )
            $('.modal-popup.notify').show();
            $('#bukti_pembayaran').on('change', function(e){

                $('.modal-popup.notify').show();
            });
        @else
        $('#bukti_pembayaran').on('change', function(e){

            $('.btn-send').removeAttr('disabled');
        });
         @endif

        $('.btn-action .close').on('click',function(e){
            e.preventDefault()
            e.stopPropagation()
            var button = $('.modal-popup').hide();
        });

    })


    function CekjamKosong(){

        data = {};
        data['tanggal_booking'] = $('#tanggal_booking').val();
        data['type_time'] = $('#type_time').val();
        data['id_room'] = $('#room').val();
        //var time = getTime();
        //console.log(data);
        $.ajax({
            url : '{{ route('cek.jam') }}',
            method : 'POST',
            type: 'json',
            data: {
                data:data,
                _token : "{{ csrf_token() }}"

            },

            success : function(e){
                console.log(e);
                $('.jam').html(' <option selected>Select Hour</option>');

                $.each(e.data, function(key, data){
                    $('.jam').append("<option value="+data+">"+data+':00'+"</option>");
                });
            },
            done: function(){

            }

        }).fail(function(data){
            console.log(data);
        });
    }
</script>

@endsection

