<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if (isset($_GET['cikis'])) { session_destroy(); header("Location: login.php"); exit; }
if (isset($_GET['sil'])) { $database->delete("news", ["id" => $_GET['sil']]); header("Location: admin.php"); exit; }
$haberler = $database->select("news", "*", ["ORDER" => ["id" => "DESC"]]);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3 mb-4">
    <a class="navbar-brand" href="#">Panel</a>
    <div>
        <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="users.php" class="btn btn-warning btn-sm me-2">Kullanıcılar</a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-info btn-sm me-2">Siteyi Gör</a>
        <a href="admin.php?cikis=1" class="btn btn-danger btn-sm">Çıkış</a>
    </div>
</nav>

<div class="container bg-white p-4 shadow-sm border">
    <div class="d-flex justify-content-between mb-3">
        <h3>Haberler</h3>
        <a href="editor.php" class="btn btn-success">+ Yeni Ekle</a>
    </div>
    <table id="tablo" class="table table-striped table-bordered w-100">
        <thead><tr><th>ID</th><th>Başlık</th><th>Tarih</th><th>İşlem</th></tr></thead>
        <tbody>
            <?php foreach($haberler as $h): ?>
            <tr>
                <td><?= $h['id'] ?></td>
                <td><?= $h['title'] ?></td>
                <td><?= $h['date'] ?></td>
                <td>
                    <a href="editor.php?id=<?= $h['id'] ?>" class="btn btn-primary btn-sm">Düzenle</a>
                    <a href="admin.php?sil=<?= $h['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Silinsin mi?')">Sil</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $('#tablo').DataTable({
        "lengthChange": false, "pageLength": 10,
        "language": {
            "search": "Ara:", "zeroRecords": "Kayıt yok", "info": "Toplam _TOTAL_ kayıttan _START_ - _END_ arası",
            "paginate": { "next": "İleri", "previous": "Geri" }
        }
    });
</script>
</body>
</html>