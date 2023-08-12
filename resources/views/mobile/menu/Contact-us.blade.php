@extends('mobile.Tamplate.main')
@section('tittel', 'Contact Goodfellas')

@section('content')
<div class="page-content">
    <div class="mapouter">
        <div class="gmap_canvas">
            <iframe class="gmap_iframe" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=Kebayoran Arcade 5, Blok F5 No. 19, Bintaro Sektor VII, Pd. Pucung, Kec. Pd. Aren, Kota Tangerang Selatan, Banten 152292880 Broadway, New York&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
            <a href="https://embedmapgenerator.com/">embed google maps in website</a>
        </div>
    </div>

    <div class="judul-border m-top-buttom">
        <div class="txt-judul">
            <p class="text">Contact Us </p>
        </div>
    </div>
    <div class="form">
        <div class="contact">
            @if (session()->has('Success'))

            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('Success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

              </div>

            @endif



            @if (session()->has('loginError'))

            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('loginError') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

              </div>

            @endif
            <form action="{{ route('post.message') }}" method="post" class="row" enctype="multipart/form-data">
                @csrf
                <div class="col-md-6 ">
                    <label for="name" class="form-label">Your Name</label>

                    <input type="text" class="form-control @error('name') is-invalid @enderror " id="name" name="name" >

                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>
                <div class="col-md-6 ">
                    <label for="email" class="form-label">Email</label>

                    <input type="email" class="form-control @error('email') is-invalid @enderror " id="email" name="email" >

                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                <div class="col-md-6 mt-3">
                    <label for="Phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mt-3">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea type="text" class="form-control @error('message') is-invalid @enderror" id="message" name="message"></textarea>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="btn-send-message">
                    <button class="btn btn-send" type="submit"> Send Message</button>
                </div>

            </form>
        </div>
    </div>
</div>

@stop
