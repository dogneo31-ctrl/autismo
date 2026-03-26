<?php
require 'conexao.php';

$id = $_GET['id'];

$sql = "SELECT * FROM pessoas WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$p = $stmt->fetch();

$url = "http://localhost/autismo/detalhes.php?id=" . $id;
$qr = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($url);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Carteirinha</title>
</head>

<body>

<div class="carteira">

    <!-- 🔷 FUNDO -->
    <div class="fundo"></div>

    <!-- 🔝 LOGO -->
    <div class="topo-logo">
        <img src="assets/prefeitura.png">
    </div>

    <!-- FOTO -->
    <div class="foto">
        <?php if ($p['foto']): ?>
            <img src="uploads/<?= $p['foto'] ?>">
        <?php endif; ?>
    </div>

    <!-- INFO -->
    <div class="info">
        <div class="nome"><?= $p['nome'] ?></div>
        <div class="cpf"><?= $p['cpf'] ?></div>

        <div class="nivel nivel-<?= $p['nivel_suporte'] ?>">
            Nível <?= $p['nivel_suporte'] ?>
        </div>
    </div>

    <!-- QR -->
    <div class="qr">
        <img src="<?= $qr ?>">
    </div>

</div>

<div style="text-align:center; margin-top:15px;">
    <button class="btn btn-primary" onclick="window.print()">Imprimir</button>
</div>

</body>
</html>