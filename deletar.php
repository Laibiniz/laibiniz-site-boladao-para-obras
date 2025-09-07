<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM materiais WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=Material deletado com sucesso");
    } else {
        echo "Erro ao deletar: " . $conn->error;
    }
} else {
    echo "ID não informado!";
}

$conn->close();
?>
