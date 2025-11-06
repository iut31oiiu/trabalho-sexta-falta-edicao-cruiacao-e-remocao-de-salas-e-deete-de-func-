<?php
// login.php - Página única para Login e Cadastro Inicial

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inclui a conexão com o banco de dados
require 'db_connect.php'; 

// Se o usuário JÁ ESTIVER LOGADO, redireciona para a página principal
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header('Location: index.php');
    exit;
}


$mensagemLoginErro = '';
$mensagemCadastroSucesso = '';
$mensagemCadastroErro = '';

// Verifica se a requisição foi feita usando o método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Usa um campo oculto para determinar qual formulário foi submetido
    $action = $_POST['action'] ?? ''; 

    // ==========================================================
    // AÇÃO DE LOGIN (Formulário Superior)
    // ==========================================================
    if ($action === 'login') {
        $cpf = trim($_POST['username'] ?? ''); 
        $senha = $_POST['password'] ?? ''; 

        $query = "SELECT cpf, nome FROM funcionario WHERE cpf = :cpf AND senha = :senha"; 
        
        try {
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':cpf', $cpf, PDO::PARAM_INT);
            $stmt->bindParam(':senha', $senha, PDO::PARAM_INT);
            $stmt->execute();
            
            $usuario = $stmt->fetch();

            if ($usuario) { 
                $_SESSION['logado'] = true;
                $_SESSION['username'] = $usuario['nome']; 
                header('Location: index.php');
                exit;
            } else {
                $mensagemLoginErro = 'Usuário (CPF) ou senha inválidos.';
            }
        } catch (PDOException $e) {
            $mensagemLoginErro = 'Erro de autenticação. Tente novamente mais tarde.';
        }
    } 
    
    // ==========================================================
    // AÇÃO DE CADASTRO (Formulário Inferior)
    // ==========================================================
    elseif ($action === 'cadastro') {
        $cpf = $_POST['reg_cpf'] ?? null;
        $nome = trim($_POST['reg_nome'] ?? '');
        $senha = $_POST['reg_senha'] ?? null;

        if (empty($cpf) || empty($nome) || empty($senha)) {
            $mensagemCadastroErro = "Todos os campos de cadastro são obrigatórios.";
        } else {
            $queryInsert = "INSERT INTO funcionario 
                            (cpf, nome, senha) 
                            VALUES 
                            (:cpf, :nome, :senha)";
            try {
                $stmt = $pdo->prepare($queryInsert);
                $stmt->bindValue(':cpf', $cpf, PDO::PARAM_INT);
                $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
                $stmt->bindValue(':senha', $senha, PDO::PARAM_INT);
                $stmt->execute();
                
                $mensagemCadastroSucesso = 'Funcionário (CPF: ' . htmlspecialchars($cpf) . ') cadastrado com sucesso! Faça o login.';
                // Limpa campos para evitar reenvio
                unset($_POST); 
                
            } catch (PDOException $e) {
                // Código 23000 é para violação de chave única (CPF duplicado)
                if ($e->getCode() == 23000) {
                    $mensagemCadastroErro = "Erro: O CPF (" . htmlspecialchars($cpf) . ") já está cadastrado.";
                } else {
                    $mensagemCadastroErro = "Erro ao cadastrar: " . $e->getMessage();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <title>Login e Cadastro - Inventário</title>
</head>
<body class="login-body">
    <div class="login-container">
        
        <h1 style="border-bottom: 2px solid #ccc; padding-bottom: 15px;">Acesso ao Sistema</h1>
        
        <?php if (!empty($mensagemLoginErro)): ?>
            <div class="alerta-erro"><?= $mensagemLoginErro ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <input type="hidden" name="action" value="login">
            
            <label for="username">CPF (Usuário):</label>
            <input type="number" id="username" name="username" required>
            
            <label for="password">Senha:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit" class="btn-filtrar">Entrar</button>
        </form>

        <br><br>
        
        <h1 style="border-top: 1px solid #eee; padding-top: 15px; margin-top: 30px;">Primeiro Cadastro</h1>

        <?php if (!empty($mensagemCadastroSucesso)): ?>
            <div class="alerta-patrimonio-movido" style="background-color: #d4edda; border-color: #c3e6cb; color: #155724; font-weight: bold;">
                <?= $mensagemCadastroSucesso ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($mensagemCadastroErro)): ?>
            <div class="alerta-erro"><?= $mensagemCadastroErro ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="form-cadastro">
            <input type="hidden" name="action" value="cadastro">
            
            <label for="reg_cpf">CPF (Será usado como Usuário de Login):</label>
            <input type="number" id="reg_cpf" name="reg_cpf" min="10000000000" required>

            <label for="reg_nome">Nome Completo:</label>
            <input type="text" id="reg_nome" name="reg_nome" required>

            <label for="reg_senha">Senha Inicial (Apenas números):</label>
            <input type="number" id="reg_senha" name="reg_senha" min="100000" required>
            
            <button type="submit" class="btn-novo-patrimonio" style="width: 100%; margin-top: 10px;">
                Cadastrar Novo Funcionário
            </button>
        </form>
    </div>
</body>
</html>