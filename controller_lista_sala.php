<?php
require 'auth_check.php';
require "db_connect.php"; 

$filtros = [];
$whereClauses = [];
$params = [];
$nomeSalaAtual = null;
$avisoBaixa = $_GET['aviso_baixa'] ?? null;
$errorMessage = null;

if (empty($_GET['nome_sala'])) {
    header("Location: index.php");
    exit;
}

$nomeSalaAtual = trim($_GET['nome_sala']);
$whereClauses[] = "nome_sala = :nome_sala_atual";
$params[':nome_sala_atual'] = $nomeSalaAtual;
$filtros['nome_sala'] = $nomeSalaAtual; 

if (!empty($_GET['codigo'])) {
    $codigo = trim($_GET['codigo']);
    if (is_numeric($codigo)) {
        $whereClauses[] = "codigo = :codigo";
        $params[':codigo'] = $codigo;
        $filtros['codigo'] = $codigo;
    }
}

if (!empty($_GET['tipo'])) {
    $tipo = trim($_GET['tipo']);
    $whereClauses[] = "tipo LIKE :tipo";
    $params[':tipo'] = "%" . $tipo . "%";
    $filtros['tipo'] = $tipo;
}
if (!empty($_GET['marca'])) {
    $marca = trim($_GET['marca']);
    $whereClauses[] = "marca LIKE :marca";
    $params[':marca'] = "%" . $marca . "%";
    $filtros['marca'] = $marca;
}
if (!empty($_GET['ano'])) {
    $ano = trim($_GET['ano']);
    if (is_numeric($ano)) {
        $whereClauses[] = "ano = :ano";
        $params[':ano'] = $ano;
        $filtros['ano'] = $ano;
    }
}


$selecionaPatrimonio = "SELECT * FROM patrimonio";

if (!empty($whereClauses)) {
    $selecionaPatrimonio .= " WHERE " . implode(" AND ", $whereClauses);
}

$selecionaPatrimonio .= " ORDER BY codigo ASC";

$resultPatrimonio = [];

try {
    $stmt = $pdo->prepare($selecionaPatrimonio);
    
    // Bind dinâmico
    foreach ($params as $key => &$value) {
        $stmt->bindParam($key, $value);
    }
    
    $stmt->execute();
    $resultPatrimonio = $stmt->fetchAll();
} catch (PDOException $e) {
    $errorMessage = "<h1 style='color: red;'>Erro ao listar patrimônio: </h1>" . $e->getMessage();
}

include 'view_lista_sala.php';
?>