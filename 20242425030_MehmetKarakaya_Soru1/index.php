<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Sistemi</title>
    <style>
        .error { color: red; font-weight: bold; }
        .success { color: green; font-weight: bold; }
        form { margin-top: 20px; }
    </style>
</head>
<body>
    <h2>Kullanıcı Girişi</h2>
    <form action="kullanici_kontrol.php" method="POST">
        Kullanıcı Adı: <input type="text" name="username"><br><br>
        Şifre: <input type="password" name="password"><br><br>
        <button type="submit">Giriş Yap</button>
    </form>
</body>
</html>