<?php
$jumlah_belanja = 0;
$harga = 0;
$diskon = 0;
$total_harga = 0;

if (isset($_POST['hitung'])) {
    $jumlah_belanja = (int) $_POST['jumlah_belanja'];
    $harga = (int) $_POST['harga'];
    
    if ($jumlah_belanja >= 20 && $jumlah_belanja <= 39) {
        $diskon = $harga * 0.1; 
    }
    elseif ($jumlah_belanja >= 40 && $jumlah_belanja <= 99) {
        $diskon = $harga * 0.2;
    }
    elseif ($jumlah_belanja >= 100) {
        $diskon = $harga * 0.5;
    }
    else {
        $diskon = 0;
    }

    $total_harga = $harga - $diskon;
}
?>