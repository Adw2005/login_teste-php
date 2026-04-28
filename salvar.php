<?php
include("conexao.php");

$nome = $_POST['nome'];
$usuario = $_POST['usuario'];
$senha = md5($_POST['senha']);

$sql = "INSERT INTO usuarios (nome, usuario, senha) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome, $usuario, $senha);
$stmt->execute();

header("Location: dashboard.php");
?>