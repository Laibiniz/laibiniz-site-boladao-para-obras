<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];
    $unidade = $_POST['unidade'];
    $custo = $_POST['custo'];

    $sql = "UPDATE materiais SET nome='$nome', quantidade=$quantidade, unidade='$unidade', custo=$custo WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=Material atualizado com sucesso");
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
}
$conn->close();
?>
