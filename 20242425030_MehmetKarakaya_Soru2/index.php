<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Soru 2 - Alışveriş Sepeti</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; padding: 20px; }
        .form-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 5px; margin-top: 20px; cursor: pointer; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Sepet Hesapla</h2>
    <form action="sepet_toplam.php" method="POST">
        <label>Ürün Adı:</label>
        <input type="text" name="urun_adi" required>

        <label>Ürün Fiyatı (TL):</label>
        <input type="number" step="0.01" name="fiyat" required>

        <label>Adet:</label>
        <input type="number" name="adet" required>

        <label>KDV Oranı (% - En az 20):</label>
        <input type="number" name="kdv" min="20" required>

        <label>İndirim Kodu (Opsiyonel):</label>
        <input type="text" name="indirim_kodu" placeholder="Örn: IND20 veya IND50">

        <button type="submit">Hesapla</button>
    </form>
</div>

</body>
</html>