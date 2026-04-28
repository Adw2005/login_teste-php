<?php
include("conexao.php");

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<link rel="stylesheet" href="login.css">
<div class="corpo">
      <div class="wrapper">
        <h1>Editar</h1>
        <form method="POST" action="atualizar.php">
            <input type="hidden" name="id" value="<?= $user['id'] ?>"/>
            <div class="inputbox">
            <input type="text" name="nome" value="<?= $user['nome'] ?>"/>
            </div>
            <div class="inputbox">
            <input type="text" name="usuario" value="<?= $user['usuario'] ?>" />
            </div>    
            <button class="btn1" type="submit">Atualizar</button>  
        </form>
      </div>
</div>