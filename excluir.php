<?php
require 'conexao.php';

$id = $_GET['id'];

$sql = "DELETE FROM pessoas WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: index.php");