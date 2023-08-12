@php
    Session::flash('pop-up','notification')
@endphp

@auth
@else
<div class="popup-container">
    <div class="card-popup">
        <div class="header-popup">
            <div class="close">X</div>
        </div>
        <div class="isi-popup">
            <div class="text">
                Join to Become a Goodfellas Member and Get Interesting Benefits for You
            </div>

        </div>
        <div class="link">
            <div class="text" > <a href="href="{{ url('/register') }}""> Join Now </a></div>

        </div>
    </div>
</div>
@endauth
