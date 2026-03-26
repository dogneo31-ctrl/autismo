<?php
require 'conexao.php';

if (!isset($_GET['id'])) {
    die("ID não informado");
}

$id = $_GET['id'];

$sql = "SELECT * FROM pessoas WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    die("Pessoa não encontrada");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Detalhes</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="perfil-container">

    <div class="perfil-header">
        <?php if ($p['foto']): ?>
            <img src="uploads/<?= $p['foto'] ?>" class="foto-perfil">
        <?php endif; ?>

        <h2><?= htmlspecialchars($p['nome']) ?></h2>
    </div>

    <div class="perfil-corpo">

        <div>
            <div class="label">CPF</div>
            <div class="valor"><?= htmlspecialchars($p['cpf']) ?></div>
        </div>

        <br>

        <div>
            <div class="label">Nível</div>
            <div class="valor">
                <span class="nivel nivel-<?= $p['nivel_suporte'] ?>">
                    Nível <?= $p['nivel_suporte'] ?>
                </span>
            </div>
        </div>

        <br>

        <div>
            <div class="label">Contato</div>
            <div class="valor"><?= htmlspecialchars($p['contato_emergencia']) ?></div>
        </div>

        <br>

        <div>
            <div class="label">Observações</div>
            <div class="caixa-texto">
                <?= nl2br(htmlspecialchars($p['necessidades'] ?: 'Nenhuma observação')) ?>
            </div>
        </div>

        <div class="acoes">
            <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-success">Editar</a>
            <a href="excluir.php?id=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
            <a href="carteirinha.php?id=<?= $p['id'] ?>" class="btn btn-primary">Carteirinha</a>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>

    </div>

</div>

</body>
</html>