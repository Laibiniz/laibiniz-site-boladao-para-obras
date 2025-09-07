<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Controle de Materiais - Obra Creche</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>📦 Controle de Materiais</h1>
    <a href="adicionar.php">➕ Adicionar Material</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Quantidade</th>
            <th>Unidade</th>
            <th>Custo</th>
            <th>Ações</th>
        </tr>
        <?php
        $sql = "SELECT * FROM materiais";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['quantidade']}</td>
                    <td>{$row['unidade']}</td>
                    <td>R$ {$row['custo']}</td>
                    <td>
                        <a href='editar.php?id={$row['id']}'>✏️ Editar</a> | 
                        <a href='deletar.php?id={$row['id']}'>🗑️ Deletar</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
