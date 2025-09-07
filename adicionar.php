<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Material</title>
</head>
<body>
    <h1>➕ Adicionar Material</h1>
    <form method="POST">
        Nome: <input type="text" name="nome" required><br><br>
        Quantidade: <input type="number" name="quantidade" required><br><br>
        Unidade: <input type="text" name="unidade"><br><br>
        Custo (R$): <input type="text" name="custo"><br><br>
        <input type="submit" value="Salvar">
    </form>
    <a href="index.php">⬅️ Voltar</a>

<?php
if($_POST){
    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];
    $unidade = $_POST['unidade'];
    $custo = $_POST['custo'];

    $sql = "INSERT INTO materiais (nome, quantidade, unidade, custo) 
            VALUES ('$nome', '$quantidade', '$unidade', '$custo')";
    if($conn->query($sql)){
        echo "✅ Material adicionado com sucesso!";
    } else {
        echo "❌ Erro: " . $conn->error;
    }
}
?>
</body>
</html>
