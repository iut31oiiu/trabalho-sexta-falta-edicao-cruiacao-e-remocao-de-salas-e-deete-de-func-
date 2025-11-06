<?php
// controller_deleta_sala.php

require 'auth_check.php';
require "db_connect.php"; 

$nome_sala = trim($_GET['nome_sala'] ?? '');

if (empty($nome_sala)) {
    $erro = "Nome da sala não fornecido para exclusão.";
    header('Location: view_crud_salas.php?erro=' . urlencode($erro));
    exit;
}

$queryDelete = "DELETE FROM sala WHERE nome = :nome";

try {
    $stmt = $pdo->prepare($queryDelete);
    $stmt->bindValue(':nome', $nome_sala, PDO::PARAM_STR);
    $stmt->execute();
    
    $linhasAfetadas = $stmt->rowCount();

    if ($linhasAfetadas > 0) {
        $sucesso = "Sala **(" . htmlspecialchars($nome_sala) . ")** excluída com sucesso.";
        header('Location: view_crud_salas.php?sucesso=' . urlencode($sucesso));
    } else {
        $erro = "Aviso: Nenhuma sala encontrada com o nome " . htmlspecialchars($nome_sala) . " para exclusão.";
        header('Location: view_crud_salas.php?erro=' . urlencode($erro));
    }
    exit;
    
} catch (PDOException $e) {
    if ($e->getCode() === '23000' || $e->getCode() === '1451') {
        // Erro 1451/23000 = Foreign Key Constraint (sala não está vazia)
        $erro = "Erro: A sala **(" . htmlspecialchars($nome_sala) . ")** não pode ser excluída. Ela ainda contém patrimônio.";
    } else {
        error_log("Erro ao excluir sala: " . $e->getMessage());
        $erro = "Erro interno. Tente novamente.";
    }
    header('Location: view_crud_salas.php?erro=' . urlencode($erro));
    exit;
}
?>