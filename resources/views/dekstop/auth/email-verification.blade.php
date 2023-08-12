<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>GoodFellas</title>
</head>

<body>

    <div style="text-align: center;">
        {{--  <img src="https://gudangfurniture.com/img/logo-sm.png" style="width:250px;" />  --}}

        <p>
            Hallo {{$user->nama}},<br>
            Terima kasih sudah mendaftar di <a style="color:#1abbb3 !important;"
                href="http://gudangfurniture.com">Gudang
                Furniture</a><br><br>
            Lanjut mengaktivasi akun anda
        </p>
        <button type="button" class="btn" style="color:white; background-color:#1abbb3; border-color:#1abbb3; width:120px; height:35px;"><a style="color: white;"
            href=" {{route('aktivasi', ['code'=>$kode->code,'email'=>$user->email])}}">Click Here</a></button>

        <div style="line-height: normal;">
            <p>
                Best Regards<br>
                Gudang Furniture
            </p>
        </div>
        <div>
            <p>Gudang Furniture �2021</p>
        </div>
    </div>
</body>

</html>
