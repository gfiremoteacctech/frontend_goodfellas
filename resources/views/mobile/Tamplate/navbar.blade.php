<div class="wrapper">
    <div class="navbar">
      <div class="container-flex">
        <div class="brand-mobile">
            <a href="{{ url('/') }}"><img src="{{ asset('assets/img/LOGO BLACK.png') }}" alt="" srcset="" ></a>
        </div>
        <div class="menu-navbar">

            <ul class="menu">
                @auth
                <li><a href="{{ route('profile') }}"><img src="{{ asset('assets/img/user.png')}}" alt="" srcset="" class="icon"></a></li>
                @endauth
                <li>
                    <a href="{{ route('cart') }}" >
                        <img src="{{ asset('assets/img/image 2.png')}}" alt="" class="icon shopping-cart">
                        <span class="icon-header-noti" data-notify="">
                            @if(Session::has('cart'))
                            {{ count(Session::get('cart')) }}
                            @else
                             0
                            @endif
                        </span>
                    </a>
                </li>
                <li>
                    <a href="#" >
                        <img src="{{ asset('assets/img/love.png')}}" alt=""  class="icon love">
                        <span class="icon-header-noti" data-notify="">0</span>
                    </a>
                </li>
                <li>
                    @auth
                    <a href="{{ route('notif') }}" >
                        <img src="{{ asset('assets/img/icon _notification.png')}}" alt="" class="icon">
                        <span class="icon-header-noti" data-notify="">
                            {{ $notif }}
                        </span>
                    </a>
                    @else
                    <a href="{{ route('login') }}" >
                        <img src="{{ asset('assets/img/icon _notification.png')}}" alt="" width="20px">
                        <span class="icon-header-noti" data-notify="">
                           0
                        </span>
                    </a>
                    @endauth
                </li>
            </ul>
        </div>


        <div class="burger">
            <img src="{{ asset('assets/img/menu-icon.png') }}" alt="">
        </div>
         {{--  <div class="bg-sidebar"></div>  --}}


      </div>
    </div>

  </div>

  <div class="bg-sidebar">
    <ul class="sidebar">
        <li><a href="{{ url('/') }}">Home</a></li>


        @auth
        @else
        <li> <a href="{{ route('login') }}">Login</a></li>
        @endauth
        <li><a href="{{ route('about') }}">About Us</a></li>
        <li class="sub-down" id="drink"><a href="{{ url('/menu/kat','Drinks') }}">Drink <i class="bi bi-chevron-down" id="down_drink"></i></a>
            <ul class="sub drink">
                @foreach ($subkatDrink as $sub )
                <li class="item-sub"><a href="{{ url('/menu/sub')}}/{{ $sub->slug}}">{{ $sub->sub_kategori }}</a></li>
                @endforeach
            </ul>
        </li>
        <li class="sub-down" id="food"><a href="{{ url('/menu/kat','Foods') }}">Food <i class="bi bi-chevron-down" id="down_food"></i></a>
            <ul class="sub food">
                @foreach ($subkatFood as $sub )
                <li class="item-sub"><a href="{{ url('/menu/sub')}}/{{ $sub->slug }}">{{ $sub->sub_kategori }}</a></li>
                @endforeach
            </ul>
        </li>

        <li><a href="{{ route('vip') }}">VIP Room</a></li>
        <li><a href="{{ route('contact') }}">Contact Us</a></li>
     </ul>
</div>

<script>

    $('.bg-sidebar').addClass('hidde');

    $(()=>{

        $('.burger').on('click', function(e){
            $('.bg-sidebar').removeClass('hidde');
            $('.sidebar').removeClass('hidde');
            $('.sidebar').addClass('show-bar');
        })



        $('.bg-sidebar').on('click', function(e){

            $('.bg-sidebar').addClass('hidde');
            $('.sidebar').addClass('hidde');
            $('.sidebar').removeClass('show-bar');

        })

        $('#down_drink').on('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            if($(this).hasClass('active')){
                $(this).removeClass('active');
                $('.drink').addClass('sub-hidde');
            }else{
                $(this).addClass('active');
                $('.drink').removeClass('sub-hidde');
                $('.drink').addClass('sub-show');

                $('.food').addClass('sub-hidde');
            }

        })

        $('#down_food').on('click', function(e){
            e.stopPropagation();
            e.preventDefault();
            if($(this).hasClass('active')){
                $(this).removeClass('active');
                $('.food').addClass('sub-hidde');
            }else{
                $(this).addClass('active');
                $('.food').removeClass('sub-hidde');
                $('.food').addClass('sub-show');
                $('.drink').addClass('sub-hidde');
            }

        })
    })
</script>

