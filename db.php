<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "gerenciador_tarefas";

$conn = new mysqli($servername, $username, "root", $dbname);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>