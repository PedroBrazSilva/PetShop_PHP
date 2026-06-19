<?php
session_start();
require 'bd.php';

$erro = '';
$sucesso = '';

// Se já está logado, redireciona
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'login') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Por favor, preencha todos os campos.';
    } else {
        try {
            $pdo = obterConexao();
            $stmt = $pdo->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ?');
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['nome_usuario'] = $usuario['nome'];
                session_regenerate_id(true);
                header('Location: dashboard.php');
                exit;
            } else {
                $erro = 'Email ou senha incorretos.';
            }
        } catch (Exception $e) {
            $erro = 'Erro ao processar login: ' . $e->getMessage();
        }
    }
}

// Processar cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'cadastro') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha)) {
        $erro = 'Por favor, preencha todos os campos.';
    } elseif ($senha !== $confirmar_senha) {
        $erro = 'As senhas não conferem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter no mínimo 6 caracteres.';
    } else {
        try {
            $pdo = obterConexao();
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
            $stmt->execute([$nome, $email, $senha_hash]);
            
            $sucesso = 'Cadastro realizado com sucesso! Faça login para continuar.';
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                $erro = 'Este email já está cadastrado.';
            } else {
                $erro = 'Erro ao realizar cadastro: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetShop Manus - Autenticação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f3e9f8 0%, #fce4ec 50%, #e0f2f1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container-autenticacao {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .card-autenticacao {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(139, 92, 246, 0.1);
            backdrop-filter: blur(10px);
        }

        .card-header-custom {
            text-align: center;
            padding: 40px 30px 30px;
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        }

        .titulo-principal {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #6b5b95;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitulo {
            font-size: 14px;
            color: #a89bb9;
            font-weight: 300;
            letter-spacing: 1px;
        }

        .card-body-custom {
            padding: 30px;
        }

        .abas {
            display: flex;
            gap: 0;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0e6f6;
        }

        .aba {
            flex: 1;
            padding: 12px 0;
            text-align: center;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: #a89bb9;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            background: none;
            border: none;
        }

        .aba.ativa {
            color: #6b5b95;
            border-bottom-color: #d4a5d4;
        }

        .aba:hover {
            color: #8b5cf6;
        }

        .conteudo-aba {
            display: none;
        }

        .conteudo-aba.ativo {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group-custom {
            margin-bottom: 20px;
        }

        label {
            font-size: 13px;
            font-weight: 500;
            color: #6b5b95;
            margin-bottom: 8px;
            display: block;
            letter-spacing: 0.5px;
        }

        .form-control {
            border: 1px solid #e8dff5;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
            background: #fafbfc;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            border-color: #d4a5d4;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(212, 165, 212, 0.1);
            outline: none;
        }

        .btn-autenticacao {
            width: 100%;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #8b5cf6 0%, #d4a5d4 100%);
            color: white;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alerta {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid;
        }

        .alerta-erro {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-left-color: #dc2626;
        }

        .alerta-sucesso {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
            border-left-color: #16a34a;
        }

        .linha-decorativa {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4a5d4, transparent);
            margin: 0 auto 20px;
        }

        @media (max-width: 576px) {
            .container-autenticacao {
                max-width: 100%;
            }

            .titulo-principal {
                font-size: 24px;
            }

            .card-header-custom {
                padding: 30px 20px 20px;
            }

            .card-body-custom {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container-autenticacao">
        <div class="card-autenticacao">
            <div class="card-header-custom">
                <h1 class="titulo-principal">PetShop</h1>
                <p class="subtitulo">CUIDADO COM CARINHO</p>
                <div class="linha-decorativa"></div>
            </div>

            <div class="card-body-custom">
                <?php if ($erro): ?>
                    <div class="alerta alerta-erro">
                        <?php echo htmlspecialchars($erro); ?>
                    </div>
                <?php endif; ?>

                <?php if ($sucesso): ?>
                    <div class="alerta alerta-sucesso">
                        <?php echo htmlspecialchars($sucesso); ?>
                    </div>
                <?php endif; ?>

                <div class="abas">
                    <button class="aba ativa" onclick="trocarAba('login')">Login</button>
                    <button class="aba" onclick="trocarAba('cadastro')">Cadastro</button>
                </div>

                <!-- Formulário de Login -->
                <div id="login" class="conteudo-aba ativo">
                    <form method="POST">
                        <input type="hidden" name="acao" value="login">
                        
                        <div class="form-group-custom">
                            <label for="email_login">Email</label>
                            <input type="email" id="email_login" name="email" class="form-control" required>
                        </div>

                        <div class="form-group-custom">
                            <label for="senha_login">Senha</label>
                            <input type="password" id="senha_login" name="senha" class="form-control" required>
                        </div>

                        <button type="submit" class="btn-autenticacao btn-login">Entrar</button>
                    </form>
                </div>

                <!-- Formulário de Cadastro -->
                <div id="cadastro" class="conteudo-aba">
                    <form method="POST">
                        <input type="hidden" name="acao" value="cadastro">
                        
                        <div class="form-group-custom">
                            <label for="nome_cadastro">Nome Completo</label>
                            <input type="text" id="nome_cadastro" name="nome" class="form-control" required>
                        </div>

                        <div class="form-group-custom">
                            <label for="email_cadastro">Email</label>
                            <input type="email" id="email_cadastro" name="email" class="form-control" required>
                        </div>

                        <div class="form-group-custom">
                            <label for="senha_cadastro">Senha</label>
                            <input type="password" id="senha_cadastro" name="senha" class="form-control" required>
                        </div>

                        <div class="form-group-custom">
                            <label for="confirmar_senha">Confirmar Senha</label>
                            <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control" required>
                        </div>

                        <button type="submit" class="btn-autenticacao btn-login">Criar Conta</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function trocarAba(nomeAba) {
            // Esconder todos os conteúdos
            const conteudos = document.querySelectorAll('.conteudo-aba');
            conteudos.forEach(c => c.classList.remove('ativo'));

            // Desativar todas as abas
            const abas = document.querySelectorAll('.aba');
            abas.forEach(a => a.classList.remove('ativa'));

            // Mostrar conteúdo selecionado
            document.getElementById(nomeAba).classList.add('ativo');

            // Ativar aba selecionada
            event.target.classList.add('ativa');
        }
    </script>
</body>
</html>
