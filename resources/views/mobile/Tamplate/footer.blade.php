<div class="footer">
    <div class="base-part">
        <div class="part-menu-footer">
            <div class="image-logo">
                <img src="{{ asset('assets/img/LOGO PUTIH.png') }}" alt="" srcset="" >
            </div>

            <div class="part-bottom-footer">
                <div class="isi-footer">
                    <ul class="sosial-media">
                        <li>
                            <a href="mailto:Goodfellas.coffee1@gmail.com?Subject=ContactUs">
                                <div class="icon-image">
                                    <img src="{{ asset('assets/img/email (2).png') }}" alt="" srcset="">
                                </div>
                           </a>
                        </li>
                        <li>
                            <a href="tel:085847575713">
                                <div class="icon-image">
                                    <img src="{{ asset('assets/img/phone-call.png') }}" alt="" srcset="">
                                </div>
                            </a>
                        </li>
                        <li>
                            {{--  <a class="wa" href="whatsapp://send?phone=+6287788530555&amp;text=Halo Admin, Saya ingin mengunjungi GOODFELLAS">  --}}
                                <div class="icon-image" id="wa">
                                    <img src="{{ asset('assets/img/whatsapp.png') }}" alt="" srcset="">
                                </div>
                            {{--  </a>  --}}
                        </li>
                        <li>
                            <a href="https://www.instagram.com/goodfellas.coffee/">
                                <div class="icon-image">
                                    <img src="{{ asset('assets/img/instagram (2).png') }}" alt="" srcset="">
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="bottom-footer">
                    <p style="font-size: 10px;">Kebayoran Arcade 5, Blok F5 No. 19, Bintaro Sektor VII, Pd. Pucung, Kec. Pd. Aren, Kota Tangerang Selatan, Banten 15229</p>
                    <small style="font-size: 8px;">© 2022 PT.Griya Fortuna Kuliner , All Rights Reserved.</small>
                </div>
            </div>

        </div>

    </div>


</div>

<script>

    $('#wa').on('click', function(e){
        var waURL = 'https://api.whatsapp.com/send/?phone=6287788530555&text=Halo%20Admin,%20Saya%20ingin%20mengunjungi%20GOODFELLAS';
        window.open(waURL);
    })
</script>    
