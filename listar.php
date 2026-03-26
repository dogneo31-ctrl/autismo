<?php
require 'conexao.php';

$busca = $_GET['busca'] ?? '';

if ($busca) {
    $stmt = $pdo->prepare("SELECT * FROM pessoas 
    WHERE nome LIKE ? OR cpf LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$busca%", "%$busca%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM pessoas ORDER BY id DESC");
}

$pessoas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Lista</title>
</head>

<body>

<div class="navbar">Pessoas Cadastradas</div>

<div class="container">

<div class="card">

<form method="GET">
<input name="busca" placeholder="Buscar por nome ou CPF" value="<?= $busca ?>">
<button class="btn btn-secondary">Buscar</button>
</form>

</div>

<div class="lista">

<?php foreach($pessoas as $p): ?>
<div class="item">
<strong><?= $p['nome'] ?></strong><br>
<?= $p['cpf'] ?><br><br>

<a href="detalhes.php?id=<?= $p['id'] ?>" class="btn btn-success">Ver</a>
</div>
<?php endforeach; ?>

</div>

<a href="index.php" class="btn btn-secondary">Voltar</a>

</div>

</body>
</html>