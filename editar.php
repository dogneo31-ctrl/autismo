<?php
require 'conexao.php';

$id = $_GET['id'];

$sql = "SELECT * FROM pessoas WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$p = $stmt->fetch();

if ($_POST) {

    $fotoNome = $p['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $fotoNome = md5(time()) . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $fotoNome);
    }

    $sql = "UPDATE pessoas SET 
        nome=?, cpf=?, nivel_suporte=?, contato_emergencia=?, necessidades=?, foto=? 
        WHERE id=?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nome'],
        $_POST['cpf'],
        $_POST['nivel_suporte'],
        $_POST['contato_emergencia'],
        $_POST['necessidades'],
        $fotoNome,
        $id
    ]);

    header("Location: detalhes.php?id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Editar</title>
</head>

<body>

<div class="container">

<h2>Editar Pessoa</h2>

<form method="POST" enctype="multipart/form-data">

<label>Nome</label>
<input name="nome" value="<?= $p['nome'] ?>">

<label>CPF</label>
<input name="cpf" value="<?= $p['cpf'] ?>">

<label>Nível</label>
<select name="nivel_suporte">
<option value="1" <?= $p['nivel_suporte']==1?'selected':'' ?>>1</option>
<option value="2" <?= $p['nivel_suporte']==2?'selected':'' ?>>2</option>
<option value="3" <?= $p['nivel_suporte']==3?'selected':'' ?>>3</option>
</select>

<label>Contato</label>
<input name="contato_emergencia" value="<?= $p['contato_emergencia'] ?>">

<label>Necessidades</label>
<textarea name="necessidades"><?= $p['necessidades'] ?></textarea>

<label>Foto</label>
<input type="file" name="foto">

<button class="btn btn-success">Salvar</button>

</form>

<a href="detalhes.php?id=<?= $id ?>" class="btn btn-secondary">Cancelar</a>

</div>

</body>
</html>