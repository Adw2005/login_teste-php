<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body class="dark">

<div class="container">

    <div class="top-bar">
        <h2>Dashboard</h2>
        <a href="logout.php" class="btn btn-delete">Sair</a>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total</h3>
            <p>
                <?php
                $r = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc();
                echo $r['total'];
                ?>
            </p>
        </div>

        <div class="card">
            <h3>Usuários</h3>
            <p>Gerenciamento</p>
        </div>
    </div>

    <a href="cadastrar.php" class="btn btn-add">+ Novo Usuário</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Usuário</th>
            <th>Ações</th>
        </tr>

        <?php
        $sql = "SELECT * FROM usuarios";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nome']}</td>
                <td>{$row['usuario']}</td>
                <td>
                    <a class='btn btn-edit' href='editar.php?id={$row['id']}'>Editar</a>
                    <a class='btn btn-delete' href='excluir.php?id={$row['id']}'>Excluir</a>
                </td>
            </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>