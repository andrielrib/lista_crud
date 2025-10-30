<?php
require_once '../db.php';

function atualizarUsuario($id, $nome, $email) {
    global $conn;
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "E-mail inválido.";
    $stmt = $conn->prepare("UPDATE Usuarios SET nome = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nome, $email, $id);
    return $stmt->execute() ? "Usuário atualizado!" : "Erro: " . $conn->error;
}

function atualizarTarefa($id, $id_usuario, $descricao, $setor, $prioridade, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE Tarefas SET id_usuario = ?, descricao = ?, setor = ?, prioridade = ?, status = ? WHERE id = ?");
    $stmt->bind_param("issssi", $id_usuario, $descricao, $setor, $prioridade, $status, $id);
    return $stmt->execute() ? "Tarefa atualizada!" : "Erro: " . $conn->error;
}

function atualizarStatusTarefa($id, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE Tarefas SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    return $stmt->execute() ? "Status atualizado!" : "Erro: " . $conn->error;
}
?>