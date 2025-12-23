<?php
require 'db.php';

$arama = isset($_GET['q']) ? $_GET['q'] : "";
$ayar = ["ORDER" => ["id" => "DESC"]];

if ($arama) {
    $ayar["OR"] = ["title[~]" => $arama, "content[~]" => $arama];
}
$haberler = $database->select("news", "*", $ayar);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kırklareli Üniversitesi Gazetesi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="bg-white border-bottom py-4 text-center mb-0">
    <h1 class="fw-bold m-0">Kırklareli Üniversitesi Gazetesi</h1>
    <p class="text-muted m-0">Kampüsten Güncel Haberler</p>
</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-0">
    <div class="container-fluid">
        <form class="d-flex w-100" method="GET">
            <input class="form-control me-2" type="text" name="q" value="" placeholder="Haberlerde ara...">
            
            <button class="btn btn-primary" type="submit">Ara</button>
            
            <?php if($arama): ?>
                <a href="index.php" class="btn btn-danger ms-2" style="white-space: nowrap;">Aramayı Kapat</a>
            <?php endif; ?>
            
            <a href="login.php" class="btn btn-outline-light ms-auto">Yönetici Girişi</a>
        </form>
    </div>
</nav>

<div class="container-fluid p-0">
    <?php if(!$haberler): ?>
        <div class="alert alert-warning m-3 text-center rounded-0">Aradığınız kriterde haber bulunamadı.</div>
    <?php endif; ?>

    <div class="row no-gap">
        <?php foreach($haberler as $haber): ?>
            <?php
            // Tarih formatını düzelt (Yıl-Ay-Gün Saat:Dakika)
            $tarih = date("d.m.Y H:i", strtotime($haber['date']));
            
            // Özetleme
            $ozet = implode(" ", array_slice(explode(" ", strip_tags($haber['content'])), 0, 20));
            ?>
        <div class="col-md-4 col-12 border">
            <div class="card h-100 border-0">
                <?php if($haber['image']): ?>
                    <a href="detail.php?id=<?= $haber['id'] ?>">
                        <img src="<?= $haber['image'] ?>" class="card-img-top" style="height: 250px; object-fit: cover;">
                    </a>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title fw-bold">
                        <a href="detail.php?id=<?= $haber['id'] ?>" class="text-decoration-none text-dark">
                            <?= $haber['title'] ?>
                        </a>
                    </h5>
                    <p class="card-text text-secondary"><?= $ozet ?>...</p>
                </div>
                <div class="card-footer bg-white border-0">
                    <small class="text-muted">📅 <?= $tarih ?></small>
                    <a href="detail.php?id=<?= $haber['id'] ?>" class="btn btn-sm btn-dark float-end">Devamını Oku</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>