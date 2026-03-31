<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $urun_adi = htmlspecialchars($_POST['urun_adi']);
    $fiyat_ham = $_POST['fiyat'];
    $adet_ham = $_POST['adet'];
    $kdv_ham = $_POST['kdv'];
    $indirim_kodu = strtoupper(trim($_POST['indirim_kodu']));

    if (empty($urun_adi) || empty($fiyat_ham) || empty($adet_ham) || empty($kdv_ham)) {
        die("Lütfen zorunlu alanları doldurun!");
    }
    $fiyat = (float)$fiyat_ham;
    $adet = (int)$adet_ham;
    $kdv_orani = (float)$kdv_ham;
    $ara_toplam = $fiyat * $adet;
    $kdv_tutari = $ara_toplam * ($kdv_orani / 100);
    $indirim_orani = 0;
    $mesaj = "İndirim uygulanmadı.";
    
    if ($indirim_kodu == "IND20") {
        $indirim_orani = 20;
        $mesaj = "“IND20” indirim kodu uygulanmıştır.";
    } elseif ($indirim_kodu == "IND50") {
        $indirim_orani = 50;
        $mesaj = "“IND50” indirim kodu uygulanmıştır.";
    }
    $indirim_tutari = $ara_toplam * ($indirim_orani / 100);
    $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;
    echo "<div style='font-family: sans-serif; border: 2px solid #333; padding: 20px; width: 400px; margin: 20px auto; background: #fff;'>";
    echo "<h3>$urun_adi için toplam tutar: " . number_format($genel_toplam, 2) . " TL</h3>";
    echo "<p>Birim Fiyat: $fiyat TL</p>";
    echo "<p>Adet: $adet</p>";
    echo "<hr>";
    echo "<p>Ara Toplam: $ara_toplam TL</p>";
    echo "<p>KDV Tutarı ($kdv_orani%): $kdv_tutari TL</p>";
    echo "<p style='color: green;'>$mesaj İndirim Tutarı: $indirim_tutari TL</p>";
    echo "<hr>";
    echo "<h2 style='color: #d9534f;'>Genel Toplam: " . number_format($genel_toplam, 2) . " TL</h2>";
    echo "<a href='index.php'>Yeni Hesaplama Yap</a>";
    echo "</div>";

} else {
    header("Location: index.php");
}
?>