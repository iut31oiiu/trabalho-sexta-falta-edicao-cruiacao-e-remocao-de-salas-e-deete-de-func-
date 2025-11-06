<?php
require 'auth_check.php';
require "db_connect.php";

// A consulta agora usa a tabela 'sala' para listar todas as salas cadastradas
$querySalas = "SELECT nome FROM sala ORDER BY nome ASC"; 
$resultSalas = [];
$errorMessage = null;

try {
    $stmt = $pdo->query($querySalas);
    $resultSalas = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $errorMessage = "<h1 style='color: red;'>Erro ao listar salas: </h1>" . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <title>Inventário - Escolha a Sala</title>
</head>
<body>
    <div class="lista-salas">
        <div style="text-align: right; margin-bottom: 20px; font-size: 0.9em;">
            <span style="color: #666;">Usuário: <?= htmlspecialchars($_SESSION['username'] ?? 'N/A') ?></span> |
            <a href="view_cria_patrimonio.php" class="btn-novo-patrimonio">Novo Patrimônio</a> | 
            <a href="controller_lista_patrimonio.php" class="btn-novo-patrimonio">Lista Completa</a> | 
            <a href="logout.php" class="btn-deletar">Sair</a>
        </div>
        <h1>Inventário de Patrimônio por Sala</h1>
        
        <?php if (isset($errorMessage)): ?>
            <?= $errorMessage ?>
        <?php elseif (count($resultSalas) > 0): ?>
            <?php foreach ($resultSalas as $sala): ?>
                <a href="controller_lista_sala.php?nome_sala=<?= urlencode($sala) ?>" class="sala-item">
                    <?= htmlspecialchars($sala) ?>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma sala cadastrada. Peça ao administrador para cadastrar salas na tabela `sala`.</p>
        <?php endif; ?>

    </div>
</body>
</html>