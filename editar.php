<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM materiais WHERE id = $id";
    $result = $conn->query($sql);
    $material = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Material</title>
</head>
<body>
    <h2>Editar Material</h2>
    <form method="POST" action="salvar_edicao.php">
        <input type="hidden" name="id" value="<?= $material['id'] ?>">
        <input type="text" name="nome" value="<?= $material['nome'] ?>" required>
        <input type="number" name="quantidade" value="<?= $material['quantidade'] ?>" required>
        <input type="text" name="unidade" value="<?= $material['unidade'] ?>" required>
        <input type="number" step="0.01" name="custo" value="<?= $material['custo'] ?>" required>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>
