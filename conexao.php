<?php
$host = "localhost";
$user = "root"; // usuário padrão do XAMPP
$pass = "";     // senha padrão do XAMPP (geralmente vazia)
$db   = "creche_obra1";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>
