<!DOCTYPE html>
<html>
    <head>
        <title>Hitung Diskon</title>
        <link href="style.css" rel="stylesheet">
    </head>

    <body>
        <div class="form-container">
            <form action="../2/hasil.php" method="post">
                <h2>Menghitung Diskon</h2>

                <div class="form">
                    <label for="jumlah_belanja">Jumlah Belanja :</label>
                    <input type="number" name="jumlah_belanja" placeholder="Masukan Jumlah Belanja" required>
                </div>

                <div class="form">
                    <label for="harga">Total harga :</label>
                    <input type="number" name="harga" placeholder="Masukan Total Harga" required>
                </div>

                <div class="button">
                    <input type="submit" name="hitung" value="Hitung Diskon">
                    <input type="reset" value="Batal">
                </div>
            </form>
        </div>
    </body>
</html>
