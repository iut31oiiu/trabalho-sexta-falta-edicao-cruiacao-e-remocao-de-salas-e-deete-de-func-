<?php
// view_cria_funcionario.php

require 'auth_check.php';
// Não precisa do db_connect aqui, pois o controller irá utilizá-lo

$mensagemSucesso = $_GET['sucesso'] ?? null;
$mensagemErro = $_GET['erro'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Novo Usuário</title> <-- Título da aba alterado
</head>

<body>
    <section class="principal">
        <div style="text-align: right; margin-bottom: 20px; font-size: 0.9em;">
            <span style="color: #666;">Usuário: <?= htmlspecialchars($_SESSION['username'] ?? 'N/A') ?></span> |
            <a href="index.php" class="btn-voltar-index">Voltar para Salas</a> |
            <a href="logout.php" class="btn-deletar">Sair</a>
        </div>

        <h1>Registro de Novo Usuário</h1> <-- Título principal alterado

        <?php if ($mensagemSucesso): ?>
            <div class="alerta-patrimonio-movido" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724;">
                Funcionário **(CPF: <?= htmlspecialchars($mensagemSucesso) ?>)** cadastrado com sucesso!
                <span class="fechar" onclick="this.parentElement.style.display='none';">x</span>
            </div>
        <?php endif; ?>
        
        <?php if ($mensagemErro): ?>
            <div class="alerta-patrimonio-movido" style="background-color: #f8d7da; border-color: #f5c6cb; color: #721c24;">
                Erro: <?= htmlspecialchars($mensagemErro) ?>
                <span class="fechar" onclick="this.parentElement.style.display='none';">x</span>
            </div>
        <?php endif; ?>


        <form method="POST" action="controller_cria_funcionario.php" class="form-crud">
            
            <label for="cpf">CPF:</label>
            <input type="number" id="cpf" name="cpf" min="10000000000" required>

            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="senha">Senha Inicial (Apenas números):</label>
            <input type="number" id="senha" name="senha" min="100000" required>
            
            <button type="submit" class="btn-filtrar" style="width: 100%; margin-top: 20px;">
                Cadastrar Funcionário
            </button>
        </form>
    </section>
</body>

</html>