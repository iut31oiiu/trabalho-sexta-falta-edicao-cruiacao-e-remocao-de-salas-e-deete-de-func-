<?php
require 'auth_check.php';
require "db_connect.php"; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_cria_funcionario.php');
    exit;
}

$cpf = trim($_POST['cpf'] ?? '');
$nome = trim($_POST['nome'] ?? '');
$senha_crua = $_POST['senha'] ?? null; 

if (empty($cpf) || empty($nome) || empty($senha_crua)) {
    $erro = "Todos os campos são obrigatórios.";
    header('Location: view_cria_funcionario.php?erro=' . urlencode($erro));
    exit;
}

$senha_hash = password_hash($senha_crua, PASSWORD_DEFAULT); 

$queryInsert = "INSERT INTO funcionario 
                (cpf, nome, senha) 
                VALUES 
                (:cpf, :nome, :senha_hash)";

try {
    $stmt = $pdo->prepare($queryInsert);

    $stmt->bindValue(':cpf', $cpf, PDO::PARAM_STR); 
    $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
    $stmt->bindValue(':senha_hash', $senha_hash, PDO::PARAM_STR);
    
    $stmt->execute();
    
    header('Location: view_cria_funcionario.php?sucesso=' . urlencode($cpf));
    exit;
    
} catch (PDOException $e) {
    if ($e->getCode() === '23000') { 
        $erro = "Erro: Já existe um funcionário com este CPF.";
    } else {
        error_log("Erro ao criar funcionário: " . $e->getMessage());
        $erro = "Erro interno. Tente novamente.";
    }
    header('Location: view_cria_funcionario.php?erro=' . urlencode($erro));
    exit;
}
?>