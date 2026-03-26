<?php
session_start();
include "db.php";

// Verifica se o usuário está logado
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// Carrega os dados do usuário se ainda não estiverem na sessão
if (!isset($_SESSION["usuario_nome"]) || !isset($_SESSION["usuario_cpf"])) {
    $id = $_SESSION["usuario_id"];
    $stmt = $conn->prepare("SELECT nome, cpf FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nome, $cpf);
    if ($stmt->fetch()) {
        $_SESSION["usuario_nome"] = $nome;
        $_SESSION["usuario_cpf"] = $cpf;
    }
    $stmt->close();
}
