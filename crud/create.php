<?php
require_once '../db.php';

function criarUsuario($nome, $email) {
    global $conn;
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "E-mail inválido.";
    $stmt = $conn->prepare("INSERT INTO Usuarios (nome, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $nome, $email);
    return $stmt->execute() ? "Cadastro concluído com sucesso!" : "Erro: " . $conn->error;
}

function criarTarefa($id_usuario, $descricao, $setor, $prioridade) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO Tarefas (id_usuario, descricao, setor, prioridade) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id_usuario, $descricao, $setor, $prioridade);
    return $stmt->execute() ? "Tarefa cadastrada com sucesso!" : "Erro: " . $conn->error;
}
?>