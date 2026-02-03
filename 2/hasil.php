<?php include 'php.php'; ?>

<!DOCTYPE html>
<html>
    <head>
        <title>Hasil Perhitungan Diskon</title>
        <link href="style.css" rel="stylesheet">
    </head>

    <body>
        <div class="result">
            <h3>Hasil Perhitungan Diskon</h3>

            <table>
                <tr>
                    <td>Jumlah Belanja</td>
                    <td><?php echo $jumlah_belanja; ?></td>
                </tr>

                <tr>
                    <td>Harga Belanja</td>
                    <td>Rp <?php echo number_format($harga,0,',','.'); ?></td>
                </tr>

                <tr>
                    <td>Diskon</td>
                    <td>Rp <?php echo number_format($diskon,0,',','.'); ?></td>
                </tr>

                <tr>
                    <td>Total Harga</td>
                    <td>Rp <?php echo number_format($total_harga,0,',','.'); ?></td>
                </tr>
            </table>

            <a href="../1/hitungdiskon.php" class="button">Kembali</a>
        </div>
    </body>
</html>
