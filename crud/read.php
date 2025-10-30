<?php
require_once '../db.php';

function lerUsuarios() {
    global $conn;
    return $conn->query("SELECT * FROM Usuarios");
}

function lerTarefas() {
    global $conn;
    return $conn->query("SELECT * FROM vw_tarefas_com_usuario");
}

function lerTarefaPorId($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM vw_tarefas_com_usuario WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function lerUsuarioPorId($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM Usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>