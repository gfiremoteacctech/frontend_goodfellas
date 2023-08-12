<div class="header-dashboard">
    <div class="image-bg">
        {{--  <img src="{{ asset('assets/img/bg-profile.png') }}" alt="">  --}}
        <div class="menu-setting-profile">
            <div class="setting-menu">
                <img src="{{ asset('assets/img/icon _settings_.png') }}" alt="">
            </div>
            <div class="drop-menu off">
                <ul class="itme">
                    <li class="itm-menu forget-pass">Reset Password</li>
                    <li class="itm-menu">
                        <form action="{{ route('logout') }}" method="post">@csrf
                            <button type="submit" class="box-panel"> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
        <div class="profile">
            <div class="img-profile">
                @if(Auth()->user()->image == null)
                <img src="{{ asset('assets/img/user-profile.png') }}" alt="">
                @else
                <img src="profile-image/{{Auth()->user()->id}}/{{Auth()->user()->image}}" alt="">
                @endif
            </div>
            <div class="nama">
                Hai,{{Auth()->user()->nama}}
            </div>
            <div class="point">
                <img src="{{ asset('assets/img/coins 1.png') }}" alt="" class="icon">
                <div class="points">{{ $point}} point</div>
            </div>
            <div class="link-halaman">
                Home/Dashboard
            </div>

        </div>
        <a href="{{ route('point-reward') }}" style="width: 100%">
            <div class="get-gift">
                <div class="txt-point-gift" style="display:flex; gap:10px;">
                    <p class="text-button">Reedem Point</p>
                    <img src="{{ asset('assets/img/gift.png') }}" alt="">
                </div>

               <span class="txt-button">></span>
            </div>
        </a>
    </div>


</div>
