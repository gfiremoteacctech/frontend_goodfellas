@extends('dekstop.Tamplate.main')
@section('tittel', 'Notification')

@section('content')
<div class="content-notify">
    <div class="header-action">
        <span class="text-action-header">Tandai Semua sudah di baca</span>
    </div>
    <div class="list-notify">
        @foreach ($notif_user  as $notify )
            <div class="part-notify @if ($notify->status == 'belum di baca') active @else  @endif" data-id="{{ $notify->id }}">
                <div class="isi-notif">
                {{$notify->message}}
                </div>

                @if ($notify->status == 'belum di baca')
                <span class="action-notif" data-id="{{ $notify->id }}">Sudah di baca</span>
                @else
                @endif
            </div>
        @endforeach

    </div>
</div>
@stop

@section('scripts')
<script>
    $(()=>{

        $('.part-notify').on('click','.action-notif', function(){
            var $elmIdx = $(this);
            var Idx =$elmIdx.attr('data-id');
            $(this).submit();
            updateSatus(Idx);

        });

        $('.text-action-header').on('click', function(){
            StatusUpdateMasal();
        });

        function updateSatus(idx){

            data ={};

            data['status'] = 'sudah di baca';
            var url = "{{ route('update-status','') }}";
            baseURL = url + '/' + idx

            $.ajax({
                url : baseURL,
                method: 'POST',
                type: 'json',
                data:{
                    data:data,
                    _token: "{{ csrf_token() }}"
                },

                success: function(data){
                    console.log(data);
                    location.reload();
                }
            }).fail(function(data){
                console.log(data)
            })
        }


        function StatusUpdateMasal(){

            data ={};

            data['status'] = 'sudah di baca';
            var Baseurl = "{{ route('update-statusMasal') }}";
            $.ajax({
                url : Baseurl,
                method: 'POST',
                type: 'json',
                data:{
                    data:data,
                    _token: "{{ csrf_token() }}"
                },

                success: function(data){
                    console.log(data);
                    location.reload();
                }
            }).fail(function(data){
                console.log(data)
            })

        }
    })
</script>
@stop
