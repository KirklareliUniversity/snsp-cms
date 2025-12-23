<?php
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['ekle'])) {
    $kadi = $_POST['username'];
    if ($database->has("users", ["username" => $kadi])) {
        echo "<script>alert('Bu kullanıcı adı zaten var!');</script>";
    } else {
        $database->insert("users", [
            "username" => $kadi,
            "password" => $_POST['password'],
            "role" => $_POST['role']
        ]);
        header("Location: users.php");
    }
}

if (isset($_GET['sil'])) {
    if ($_GET['sil'] == $_SESSION['user_id']) {
        echo "<script>alert('Kendinizi silemezsiniz!');</script>";
    } else {
        $database->delete("users", ["id" => $_GET['sil']]);
        header("Location: users.php");
    }
}

$kullanicilar = $database->select("users", "*");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcılar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet"> </head>
<body class="bg-light p-4">

<div class="container bg-white p-4 shadow-sm border">
    <div class="d-flex justify-content-between mb-4">
        <h3>Kullanıcı Yönetimi</h3>
        <a href="admin.php" class="btn btn-secondary">← Geri</a>
    </div>

    <div class="card mb-4 bg-light border">
        <div class="card-body">
            <h5 class="card-title">Kişi Ekle</h5>
            <form method="POST" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="username" class="form-control" placeholder="Kullanıcı Adı" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="password" class="form-control" placeholder="Şifre" required>
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="editor">Editör</option>
                        <option value="admin">Yönetici (Admin)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="ekle" class="btn btn-success w-100">Ekle</button>
                </div>
            </form>
        </div>
    </div>

    <table id="kullaniciTablosu" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Kullanıcı Adı</th>
                <th>Şifre</th>
                <th>Rol</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($kullanicilar as $kul): ?>
            <tr>
                <td><?= $kul['username'] ?></td>
                <td><?= $kul['password'] ?></td>
                <td>
                    <span class="badge bg-<?= $kul['role']=='admin'?'danger':'info' ?>">
                        <?= $kul['role']=='admin'?'Yönetici':'Editör' ?>
                    </span>
                </td>
                <td>
                    <?php if($kul['id'] != $_SESSION['user_id']): ?>
                        <a href="users.php?sil=<?= $kul['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Silinsin mi?')">Sil</a>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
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
    $('#kullaniciTablosu').DataTable({
        "lengthChange": false,
        "pageLength": 10,
        "language": {
            "search": "Kullanıcı Ara:",
            "zeroRecords": "Eşleşen kullanıcı bulunamadı",
            "info": "Toplam _TOTAL_ kullanıcıdan _START_ - _END_ arası gösteriliyor",
            "infoEmpty": "Kayıt yok",
            "infoFiltered": "(_MAX_ kayıt içinden)",
            "paginate": { "first": "İlk", "last": "Son", "next": "Sonraki", "previous": "Önceki" }
        }
    });
</script>

</body>
</html>