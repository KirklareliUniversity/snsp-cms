<?php
require 'db.php';

if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$haber = $database->get("news", "*", ["id" => $_GET['id']]);
if (!$haber) { echo "Haber bulunamadı."; exit; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= $haber['title'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4 p-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">← Ana Sayfaya Dön</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border p-0 bg-white">
                <div class="card-body p-5">
                    <h1 class="fw-bold mb-2 display-5"><?= $haber['title'] ?></h1>
                    <p class="text-muted border-bottom pb-3 mb-4">
                        📅 <?= date("d.m.Y H:i", strtotime($haber['date'])) ?>
                    </p>
                    
                    <?php if($haber['image']): ?>
                        <img src="<?= $haber['image'] ?>" class="img-fluid w-100 mb-4 border">
                    <?php endif; ?>

                    <div class="content fs-5 lh-base text-dark" id="haberIcerigi">
                        <?= $haber['content'] ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Haber içeriğindeki tüm linkleri bul
    var linkler = document.querySelectorAll("#haberIcerigi a");

    linkler.forEach(function(link) {
        // 1. Linkleri her zaman yeni sekmede aç
        link.setAttribute("target", "_blank");

        // 2. Linkin adresi "http" veya "https" ile başlamıyorsa düzelt
        var adres = link.getAttribute("href");
        if (adres && !adres.startsWith("http://") && !adres.startsWith("https://")) {
            link.setAttribute("href", "https://" + adres);
        }
    });
</script>

</body>
</html>