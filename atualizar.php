<?php
include("conexao.php");

$id = $_POST['id'];
$nome = $_POST['nome'];
$usuario = $_POST['usuario'];

$sql = "UPDATE usuarios SET nome=?, usuario=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $nome, $usuario, $id);
$stmt->execute();

header("Location: dashboard.php");
?>