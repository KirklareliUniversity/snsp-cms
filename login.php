<?php
require 'db.php';
if (isset($_POST['giris'])) {
    $u = $database->get("users", "*", ["username" => $_POST['username']]);
    if ($u && $u['password'] == $_POST['password']) {
        $_SESSION['user_id'] = $u['id']; $_SESSION['role'] = $u['role']; header("Location: admin.php"); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet"> </head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card p-4 shadow-sm" style="width: 350px;">
        <h4 class="text-center mb-3">Kırklareli Üni.<br>Gazete Paneli</h4>
        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Kullanıcı Adı" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Şifre" required>
            <button type="submit" name="giris" class="btn btn-dark w-100">Giriş Yap</button>
        </form>
        <div class="text-center mt-3"><a href="index.php">Siteye Dön</a></div>
    </div>
</body>
</html>