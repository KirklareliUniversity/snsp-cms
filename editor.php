<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$veri = ["title" => "", "image" => "", "content" => ""];
$islem = "ekle";
if (isset($_GET['id'])) {
    $veri = $database->get("news", "*", ["id" => $_GET['id']]);
    $islem = "guncelle";
}

if (isset($_POST['kaydet'])) {
    $yeni = ["title" => $_POST['title'], "image" => $_POST['image'], "content" => $_POST['content']];
    if ($islem == "guncelle") $database->update("news", $yeni, ["id" => $_GET['id']]);
    else $database->insert("news", $yeni);
    header("Location: admin.php");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Editör</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container bg-white p-4 shadow-sm border" style="max-width: 900px;">
    <h3><?= $islem=='guncelle'?'Haberi Düzenle':'Yeni Haber Ekle' ?></h3>
    <a href="admin.php" class="btn btn-secondary btn-sm mb-3">← Vazgeç</a>

    <form method="POST" onsubmit="document.getElementById('gizli').value = document.getElementById('editor').innerHTML">
        <label class="fw-bold">Başlık</label>
        <input type="text" name="title" value="<?= htmlspecialchars($veri['title']) ?>" class="form-control mb-3" required>
        
        <label class="fw-bold">Kapak Resmi URL</label>
        <input type="text" name="image" value="<?= htmlspecialchars($veri['image']) ?>" class="form-control mb-3">
        
        <label class="fw-bold">İçerik</label>
        <div class="toolbar btn-group w-100">
            <button type="button" id="btn-bold" class="btn btn-light border" onclick="komut('bold')"><b>K</b></button>
            <button type="button" id="btn-italic" class="btn btn-light border" onclick="komut('italic')"><i>I</i></button>
            <button type="button" id="btn-underline" class="btn btn-light border" onclick="komut('underline')"><u>A</u></button>
            <button type="button" class="btn btn-light border" onclick="link()">🔗 Link Ekle</button>
            <button type="button" class="btn btn-light border" onclick="resim()">🖼️ Resim Ekle</button>
        </div>
        
        <div id="editor" contenteditable="true" onkeyup="durum()" onmouseup="durum()"><?= $veri['content'] ?></div>
        <input type="hidden" name="content" id="gizli">

        <button type="submit" name="kaydet" class="btn btn-success w-100 mt-3 p-3 fw-bold">KAYDET</button>
    </form>
</div>
<script>
    // HATALI OLAN KISIM BURADAYDI:
    // Eski: function komut(c) { document.execCommand(c, false, null); ... }
    // Yeni: function komut(c, v = null) ... Artık 'v' (value/değer) alıyor.
    function komut(c, v = null) { 
        document.execCommand(c, false, v); 
        document.getElementById('editor').focus(); 
        durum(); 
    }
    
    function durum() { 
        ['bold','italic','underline'].forEach(c => document.getElementById('btn-'+c).classList.toggle('aktif-buton', document.queryCommandState(c))); 
    }
    
    function link() { 
        let u = prompt("Link adresi (Örn: youtube.com):"); 
        if(!u) return;
        
        if (!u.startsWith('http://') && !u.startsWith('https://')) {
            u = 'https://' + u;
        }

        // Buradaki 'u' değeri artık komut fonksiyonuna doğru şekilde gidiyor
        komut('createLink', u); 
    }
    
    function resim() {
        let u=prompt("Resim Linki:"); 
        if(!u) return;
        document.execCommand('insertHTML', false, `<img src="${u}" class="img-fluid d-block w-100 my-2">`);
    }
</script>
</body>
</html>