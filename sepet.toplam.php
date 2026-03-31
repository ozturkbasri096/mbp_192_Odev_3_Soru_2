<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Veri Alımı ve Güvenlik (XSS Engelleme)
    $urun_adi = htmlspecialchars(trim($_POST['urun_adi']));
    $indirim_kodu = trim($_POST['indirim_kodu']);

    // Tür Dönüşümü
    $fiyat = (float)$_POST['urun_fiyati'];
    $adet = (int)$_POST['adet'];
    $kdv_orani = (float)$_POST['kdv_orani'];

    // Veri Kontrolü
    if (empty($urun_adi) || $fiyat <= 0 || $adet <= 0 || $kdv_orani < 20) {
        die("<h3>Hata: Lütfen tüm alanları doğru şekilde doldurun. KDV en az %20 olmalıdır.</h3>");
    }

    //Hesaplamalar
    $ara_toplam = $fiyat * $adet;
    $kdv_tutari = $ara_toplam * ($kdv_orani / 100);

    // İndirim 
    $indirim_yuzdesi = 0;
    $indirim_mesaji = "";

    if ($indirim_kodu === "IND20") {
        $indirim_yuzdesi = 20;
        $indirim_mesaji = "“IND20” indirim kodu uygulanmıştır ve ";
    } elseif ($indirim_kodu === "IND50") {
        $indirim_yuzdesi = 50;
        $indirim_mesaji = "“IND50” indirim kodu uygulanmıştır ve ";
    }

    $indirim_tutari = $ara_toplam * ($indirim_yuzdesi / 100);
    $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;

    // Beklenen Çıktı 
    echo "<h3>$urun_adi için toplam tutar: $genel_toplam TL</h3>";
    echo "Birim Fiyat: $fiyat TL<br>";
    echo "Adet: $adet<br><br>";
    echo "Ara Toplam: $ara_toplam TL<br>";
    echo "KDV Tutarı: $kdv_tutari TL<br>";
    
    if ($indirim_yuzdesi > 0) {
        echo $indirim_mesaji . "İndirim Tutarı: $indirim_tutari TL<br>";
    } else {
        echo "İndirim kodu uygulanmadı.<br>";
    }
    
    echo "<h4>Genel Toplam: $genel_toplam TL</h4>";

} else {
    echo "Lütfen önce formu doldurun.";
}
?>