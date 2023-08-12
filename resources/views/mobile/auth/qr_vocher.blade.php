<div class="codeQR">
    <p class="code">
        <?php echo  DNS2D::getBarcodeHTML(
        'Kode ='. $vocher->kode_qr. "\n".
        'QRCODE', 6,6);
    ?>
    </p>
    <div class="nama_vocher">{{ $vocher->vocher->nama_vocher }}</div>
</div>


