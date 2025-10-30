<?php

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'gerenciador_tarefas';

$conn = new mysqli($host, $user, $password, $dbname);


if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>