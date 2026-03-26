<?php
require 'conexao.php';
require 'funcoes.php';

if ($_POST) {

    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];

    if (!validarCPF($cpf)) {
        die("CPF inválido!");
    }

    $check = $pdo->prepare("SELECT id FROM pessoas WHERE cpf=?");
    $check->execute([$cpf]);

    if ($check->rowCount() > 0) {
        die("CPF já cadastrado!");
    }

    $nivel = $_POST['nivel_suporte'];
    $contato = $_POST['contato_emergencia'];
    $necessidades = $_POST['necessidades'];

    $fotoNome = null;

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $fotoNome = md5(time()) . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $fotoNome);
    }

    $stmt = $pdo->prepare("INSERT INTO pessoas 
    (nome, cpf, nivel_suporte, contato_emergencia, necessidades, foto)
    VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->execute([$nome, $cpf, $nivel, $contato, $necessidades, $fotoNome]);

    header("Location: listar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Cadastrar</title>
</head>

<body>

<div class="navbar">Cadastro</div>

<div class="container">

<div class="card">

<h2>Nova Pessoa</h2>

<form method="POST" enctype="multipart/form-data">

<input name="nome" placeholder="Nome" required>
<input name="cpf" id="cpf" placeholder="CPF" required>

<select name="nivel_suporte">
<option value="1">Nível 1</option>
<option value="2">Nível 2</option>
<option value="3">Nível 3</option>
</select>

<input name="contato_emergencia" placeholder="Contato" required>
<textarea name="necessidades"></textarea>

<input type="file" name="foto">

<button class="btn btn-primary">Salvar</button>

</form>

<a href="index.php" class="btn btn-secondary">Voltar</a>

</div>

</div>

<script>
document.getElementById('cpf').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    e.target.value = v;
});
</script>

</body>
</html>