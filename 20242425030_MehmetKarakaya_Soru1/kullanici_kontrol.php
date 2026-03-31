<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Boş alan kontrolü
    if (empty($user) || empty($pass)) {
        echo "<p style='color:orange;'>Lütfen tüm alanları doldurun.</p>";
    } 
    // Doğru bilgiler kontrolü
    elseif ($user === "admin" && $pass === "1234") {
        echo "<h2 style='color:green;'>Giriş başarılı, hoş geldiniz admin</h2>";
    } 
    // Yanlış bilgiler
    else {
        echo "<h2 style='color:red;'>Kullanıcı adı veya şifre hatalı</h2>";
    }
}
?>
<br><a href="index.php">Geri Dön</a>