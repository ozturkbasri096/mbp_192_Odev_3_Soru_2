<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Alışveriş Sepeti</title>
</head>
<body>
    <h2>Ürün Hesaplama Formu</h2>
    <form action="sepet_toplam.php" method="POST">
        Ürün Adı: <input type="text" name="urun_adi" required><br><br>
        Ürün Fiyatı: <input type="number" name="urun_fiyati" step="0.01" required><br><br>
        Ürün Adedi: <input type="number" name="adet" required><br><br>
        KDV Oranı (%): <input type="number" name="kdv_orani" min="20" required><br><br>
        İndirim Kodu: <input type="text" name="indirim_kodu"><br><br>
        <button type="submit">Hesapla</button>
    </form>
</body>
</html>