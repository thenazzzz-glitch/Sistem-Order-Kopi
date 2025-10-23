<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pemesanan Kopi Berdasarkan Mood</title>
</head>
<body>
    <h2>Pilih Mood Anda Hari Ini!☕</h2>
    <form method="post">
        <label for="mood">Mood Anda:</label>
        <select name="mood" id="mood" required>
            <option value="">-- Pilih Mood --</option>
            <option value="senang">Senang</option>
            <option value="sedih">Sedih</option>
            <option value="capek">Capek</option>
            <option value="galau">Galau</option>
        </select>
        <br><br>
        <input type="submit" value="Pesan Kopi">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $mood = $_POST["mood"];
        $kopi = "";
        $harga = 0;

        if ($mood == "senang") {
            $kopi = "Caramel Latte";
            $harga = 25000;
        } elseif ($mood == "sedih") {
            $kopi = "Americano";
            $harga = 20000;
        } elseif ($mood == "capek") {
            $kopi = "Cappuccino";
            $harga = 28000;
        } elseif ($mood == "galau") {
            $kopi = "Espresso";
            $harga = 20000;
        } else {
            $kopi = "Kopi Hitam (default)";
            $harga = 15000;
        }

        echo "<h3>Rekomendasi untuk mood '$mood':</h3>";
        echo "<p>Kopi yang cocok: <strong>$kopi</strong></p>";
        echo "<p>Harga: Rp " . number_format($harga, 0, ',', '.') . "</p>";
        echo "<p>Terima kasih telah memesan! ☕</p>";
    }
    ?>
</body>
</html>
