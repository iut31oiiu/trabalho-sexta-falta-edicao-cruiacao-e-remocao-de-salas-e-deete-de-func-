<?php
$host_bd = '127.0.0.1';
$port_bd = '3306';
$nome_bd = 'sge';
$usuario_bd = 'root';
$senha_bd = 'root'; 

$dsn = "mysql:host={$host_bd};port={$port_bd};dbname={$nome_bd};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $usuario_bd, $senha_bd);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 
    
} catch (PDOException $e) {
    error_log("Erro de Conexão com o BD: " . $e->getMessage());
    die("<h1 style='color: red;'>Erro na Conexão com o BD. Tente mais tarde.</h1>");
}
?>