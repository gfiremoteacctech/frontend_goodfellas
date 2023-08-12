<div class="layoute-bill">
        <div class="section-bill">
            <div class="content-bill">
                <div class="header-bill">
                    <img src="{{ asset('assets/img/LOGO BLACK.png') }}" alt="" class="logo">
                    <div class="name-store">Goodfellas Coffe Bintaro</div>
                    <div class="addres-store">Kebayoran Arcade 5 Blok F5 No. 19, Bintaro Sektor 7, Kota Tangerang Selatan, Banten, 15224</div>
                    <div class="phone-store"> +62 85847575713</div>
                </div>
                <div class="body-bill">
                    <div class="head-bill">
                        <div class="order-data">
                            <div class="txt-order-dt">{{ $order->created_at }}</div>
                            <div class="txt-order-dt"></div>
                        </div>
                        <div class="order-data">
                            <div class="txt-order-dt">Receipt Number</div>
                            <div class="txt-order-dt">{{ $order->kode_pemesanan }}</div>
                        </div>
                        {{--  <div class="order-data">
                            <div class="txt-order-dt">Collected By</div>
                            <div class="txt-order-dt">{{ $order->admin->nama }}</div>
                        </div>  --}}
                    </div>
                    @php
                        $total_dis = 0;
                    @endphp
                    <div class="detail-order">
                        @foreach ($detail as $k =>  $cart )
                        <div class="part-itm">
                            @php
                            $totalHarga = 0;
                            $discountTotal = 0;
                            $total_sub= 0;
                            $total = 0;

                            $discountTotal =  $totalDis ;
                            $float_dis = $discountTotal / 100;
                            $totalHarga = $cart['qty'] * $cart['harga'] ;
                            $subtotalDisCount =  $totalHarga * $float_dis;
                            $total =  $totalHarga - $subtotalDisCount;
                            $total_sub += $total;
                            @endphp
                            <div class="itms-order">
                                <div class="name-itms">{{ $cart->menu->nama_menu }}</div>
                                <div class="qty-itm">{{ $cart->qty }}</div>
                                <div class="total-prc">{{number_format(  $totalHarga, 0, ',','.')}}</div>
                            </div>
                            <div class="detail-itm">
                                @if(!@empty($cart['id_varian ']))
                                <small class="option varian-op">{{ $cart['id_varian ']->varian->nama }}</small>
                                @else
                                @endif

                                @foreach($cart->AddOptional_order as $adds)

                                    @if(!@empty( $adds ))

                                        <small class="option add-op" id_adds="">
                                            {{ $adds->optional_Add->name }} - {{ $adds->optional_Add->harga }}
                                        </small>

                                    @else
                                    @endif

                                @endforeach


                                @if(!@empty($cart['id_sales_type']))
                                <small class="option status-order" idx="{{ $cart['id_sales_type'] }}">
                                    {{ $cart->salesType->name }}
                                </small>
                                @else
                                @endif

                                @foreach($cart ->Discount_menu_order as $discounts)
                                    @php
                                        $totalDis = 0;
                                        $totalDis =+ $discounts->discount->rate_dis;
                                    @endphp
                                @if(!@empty($totalDis))
                                    @php
                                        $nominalDis = 0;
                                        $Dis = $totalDis /100 ;
                                        $nominalDis = str_replace(".", "", $totalHarga) * $Dis ;
                                        $total_dis +=  $nominalDis;
                                        // dd($total_dis);
                                    @endphp
                                <small class="option status-order" dis="{{ $totalDis }}">Discount - {{ number_format( $nominalDis, 0, ',','.') }}</small>
                                @else
                                @endif
                                @endforeach

                                @if(!@empty($cart['catatan']))
                                <small class="option status-order">{{ $cart['catatan'] }}</small>
                                @else
                                @endif
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
                <div class="footer-bill">
                    <div class="footer-sub-total">
                        <div class="total">
                            @php
                                $sub_total = 0;
                                $sub_total = $subtotal - $total_dis;
                            @endphp
                            <div class="txt-total subtotal">Subtotal:</div>
                            <div class="txt-price-total subtotal">Rp.{{number_format( $sub_total, 0, '.','.') }}</div>
                        </div>

                            @php
                                $totalTax = 0;
                            @endphp
                        @foreach ($taxs as $tax )
                            @php
                                $nominalTax = 0;
                                $desimalTax = $tax->tax_rate / 100;
                                $nominalTax = str_replace(".", "", $sub_total) * $desimalTax;
                                $totalTax += $nominalTax;
                            @endphp
                        <div class="total taxes" idx= "{{ $tax-> id }}">
                            <div class="txt-total service-change">{{ $tax->nama }} <p class="presentage">{{ $tax->tax_rate }} %</p>:</div>
                            <div class="txt-price-total nominal-tax" style="color: grey;font-size: 14px;">Rp.{{ number_format( $nominalTax, 0, '.','.') }}</div>
                        </div>

                        @endforeach

                         @php
                            $total = 0;
                            $total = $sub_total + $totalTax;
                        @endphp

                        <div class="total" style="font-weight: 800;">
                            <div class="txt-total total">Total:</div>
                            <div class="txt-price-total total" data-total="{{ $total }}">Rp.{{ number_format( $total, 0, '.','.') }}</div>
                        </div>
                        <div class="cash">
                            <div class="txt-cash">{{ $order->payment->nama }}</div>
                            <div class="cash-nominal">Rp. {{ number_format( $order->cash, 0, ',','.') }}</div>
                        </div>
                        <div class="cash">
                            <div class="txt-cash">Change</div>
                            <div class="cash-nominal">Rp. {{ number_format( $order->change_, 0, ',','.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
