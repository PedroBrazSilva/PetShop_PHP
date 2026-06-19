<?php
session_start();
require 'bd.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$pdo = obterConexao();
$sucesso = '';
$erro = '';

// Obter dados do usuário
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch();

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'atualizar') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $cep = trim($_POST['cep'] ?? '');

    if (empty($nome) || empty($email)) {
        $erro = 'Nome e email são obrigatórios.';
    } else {
        try {
            $stmt = $pdo->prepare('
                UPDATE usuarios 
                SET nome = ?, email = ?, telefone = ?, endereco = ?, cidade = ?, estado = ?, cep = ?, atualizado_em = CURRENT_TIMESTAMP
                WHERE id = ?
            ');
            $stmt->execute([$nome, $email, $telefone, $endereco, $cidade, $estado, $cep, $usuario_id]);
            
            $_SESSION['nome_usuario'] = $nome;
            $sucesso = 'Perfil atualizado com sucesso!';
            
            // Recarregar dados
            $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
            $stmt->execute([$usuario_id]);
            $usuario = $stmt->fetch();
        } catch (PDOException $e) {
            $erro = 'Erro ao atualizar perfil: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - PetShop Manus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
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
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 12px rgba(139, 92, 246, 0.08);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #6b5b95 !important;
            font-weight: 700;
        }

        .nav-link {
            color: #8b7ba8 !important;
            font-size: 14px;
            font-weight: 500;
            margin: 0 8px;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .nav-link:hover,
        .nav-link.ativo {
            color: #6b5b95 !important;
            border-bottom-color: #d4a5d4;
        }

        .btn-logout {
            background: linear-gradient(135deg, #8b5cf6 0%, #d4a5d4 100%);
            color: white !important;
            border: none;
            border-radius: 6px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.3);
        }

        .container-pagina {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .secao-titulo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #6b5b95;
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .secao-titulo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #d4a5d4, #a89bb9);
        }

        .card-pagina {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.1);
            overflow: hidden;
        }

        .card-header-pagina {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(212, 165, 212, 0.05));
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
            padding: 24px;
        }

        .card-header-pagina h5 {
            color: #6b5b95;
            font-weight: 600;
            font-size: 16px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-pagina i {
            color: #d4a5d4;
        }

        .card-body-pagina {
            padding: 30px;
        }

        .form-group-custom {
            margin-bottom: 20px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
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

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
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

        .btn-salvar {
            background: linear-gradient(135deg, #8b5cf6 0%, #d4a5d4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 32px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-salvar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-cancelar {
            background: rgba(139, 92, 246, 0.1);
            color: #6b5b95;
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 8px;
            padding: 12px 32px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 10px;
            text-decoration: none;
        }

        .btn-cancelar:hover {
            background: rgba(139, 92, 246, 0.15);
            border-color: #8b5cf6;
            color: #6b5b95;
            text-decoration: none;
        }

        .info-usuario {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(212, 165, 212, 0.05));
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .info-label {
            font-size: 12px;
            color: #a89bb9;
            font-weight: 500;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-valor {
            font-size: 14px;
            color: #6b5b95;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .secao-titulo {
                font-size: 22px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .btn-salvar,
            .btn-cancelar {
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="dashboard.php">PetShop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ativo" href="perfil.php">Perfil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="animais.php">Meus Animais</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="agendamentos.php">Agendamentos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="historico.php">Histórico</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn-logout" href="logout.php">Sair</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <div class="container-pagina">
        <h1 class="secao-titulo">Meu Perfil</h1>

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

        <div class="card-pagina">
            <div class="card-header-pagina">
                <h5><i class="bi bi-person-circle"></i> Informações Pessoais</h5>
            </div>
            <div class="card-body-pagina">
                <div class="info-usuario">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">Email</div>
                            <div class="info-valor"><?php echo htmlspecialchars($usuario['email']); ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Membro desde</div>
                            <div class="info-valor">
                                <?php 
                                    $data = new DateTime($usuario['criado_em']);
                                    echo $data->format('d/m/Y');
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST">
                    <input type="hidden" name="acao" value="atualizar">

                    <div class="form-group-custom">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                    </div>

                    <div class="form-group-custom">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group-custom">
                            <label for="telefone">Telefone</label>
                            <input type="tel" id="telefone" name="telefone" class="form-control" value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>" placeholder="(11) 99999-9999">
                        </div>

                        <div class="form-group-custom">
                            <label for="cep">CEP</label>
                            <input type="text" id="cep" name="cep" class="form-control" value="<?php echo htmlspecialchars($usuario['cep'] ?? ''); ?>" placeholder="00000-000">
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label for="endereco">Endereço</label>
                        <input type="text" id="endereco" name="endereco" class="form-control" value="<?php echo htmlspecialchars($usuario['endereco'] ?? ''); ?>" placeholder="Rua, número, complemento">
                    </div>

                    <div class="form-row">
                        <div class="form-group-custom">
                            <label for="cidade">Cidade</label>
                            <input type="text" id="cidade" name="cidade" class="form-control" value="<?php echo htmlspecialchars($usuario['cidade'] ?? ''); ?>">
                        </div>

                        <div class="form-group-custom">
                            <label for="estado">Estado</label>
                            <input type="text" id="estado" name="estado" class="form-control" value="<?php echo htmlspecialchars($usuario['estado'] ?? ''); ?>" placeholder="SP, RJ, MG...">
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <button type="submit" class="btn-salvar">
                            <i class="bi bi-check-circle"></i> Salvar Alterações
                        </button>
                        <a href="dashboard.php" class="btn-cancelar">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
