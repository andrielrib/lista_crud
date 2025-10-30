<?php
require_once '../db.php';

function deletarUsuario($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM Usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute() ? "Usuário deletado!" : "Erro: " . $conn->error;
}

function deletarTarefa($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM Tarefas WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute() ? "Tarefa deletada!" : "Erro: " . $conn->error;
}
?>