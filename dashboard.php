<?php
session_start();
require 'bd.php';

// Verificar se está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$pdo = obterConexao();

// Obter informações do usuário
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch();

// Obter próximos agendamentos
$stmt = $pdo->prepare('
    SELECT a.*, an.nome as nome_animal, s.nome as nome_servico 
    FROM agendamentos a
    JOIN animais an ON a.animal_id = an.id
    JOIN servicos s ON a.servico_id = s.id
    WHERE a.usuario_id = ? AND a.status = "agendado" AND a.data_agendamento > datetime("now")
    ORDER BY a.data_agendamento ASC
    LIMIT 3
');
$stmt->execute([$usuario_id]);
$proximos_agendamentos = $stmt->fetchAll();

// Obter total de animais
$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM animais WHERE usuario_id = ?');
$stmt->execute([$usuario_id]);
$total_animais = $stmt->fetch()['total'];

// Obter total de agendamentos realizados
$stmt = $pdo->prepare('SELECT COUNT(*) as total FROM historico_atendimentos WHERE usuario_id = ?');
$stmt->execute([$usuario_id]);
$total_atendimentos = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PetShop Manus</title>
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
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: #8b7ba8 !important;
            font-size: 14px;
            font-weight: 500;
            margin: 0 8px;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .nav-link:hover {
            color: #6b5b95 !important;
            border-bottom-color: #d4a5d4;
        }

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

        .container-dashboard {
            max-width: 1200px;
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

        .card-dashboard {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.1);
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .card-dashboard:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.15);
        }

        .card-header-dashboard {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(212, 165, 212, 0.05));
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: 12px 12px 0 0;
            padding: 20px;
        }

        .card-header-dashboard h5 {
            color: #6b5b95;
            font-weight: 600;
            font-size: 16px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-dashboard i {
            color: #d4a5d4;
            font-size: 18px;
        }

        .card-body-dashboard {
            padding: 24px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(212, 165, 212, 0.05));
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(212, 165, 212, 0.1));
            border-color: #d4a5d4;
        }

        .stat-numero {
            font-size: 32px;
            font-weight: 700;
            color: #8b5cf6;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 13px;
            color: #8b7ba8;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .agendamento-item {
            padding: 16px;
            border-left: 4px solid #d4a5d4;
            background: rgba(212, 165, 212, 0.05);
            border-radius: 6px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .agendamento-item:hover {
            background: rgba(212, 165, 212, 0.1);
            border-left-color: #8b5cf6;
        }

        .agendamento-animal {
            font-weight: 600;
            color: #6b5b95;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .agendamento-servico {
            font-size: 13px;
            color: #8b7ba8;
            margin-bottom: 6px;
        }

        .agendamento-data {
            font-size: 12px;
            color: #a89bb9;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-acao {
            background: linear-gradient(135deg, #8b5cf6 0%, #d4a5d4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 16px;
        }

        .btn-acao:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-acao-secundario {
            background: rgba(139, 92, 246, 0.1);
            color: #6b5b95;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .btn-acao-secundario:hover {
            background: rgba(139, 92, 246, 0.15);
            border-color: #8b5cf6;
        }

        .vazio-mensagem {
            text-align: center;
            padding: 40px 20px;
            color: #a89bb9;
        }

        .vazio-icone {
            font-size: 48px;
            color: #d4a5d4;
            margin-bottom: 16px;
        }

        @media (max-width: 768px) {
            .secao-titulo {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .nav-link {
                margin: 4px 0;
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
                        <a class="nav-link ativo" href="dashboard.php">
                            <i class="bi bi-house-fill"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="perfil.php">
                            <i class="bi bi-person-fill"></i> Perfil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="animais.php">
                            <i class="bi bi-paw-fill"></i> Meus Animais
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="agendamentos.php">
                            <i class="bi bi-calendar-check"></i> Agendamentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="historico.php">
                            <i class="bi bi-clock-history"></i> Histórico
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn-logout" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Sair
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <div class="container-dashboard">
        <h1 class="secao-titulo">Bem-vindo, <?php echo htmlspecialchars($usuario['nome']); ?>!</h1>

        <!-- Cards de Estatísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-numero"><?php echo $total_animais; ?></div>
                <div class="stat-label">Animais Cadastrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-numero"><?php echo count($proximos_agendamentos); ?></div>
                <div class="stat-label">Próximos Agendamentos</div>
            </div>
            <div class="stat-card">
                <div class="stat-numero"><?php echo $total_atendimentos; ?></div>
                <div class="stat-label">Atendimentos Realizados</div>
            </div>
        </div>

        <!-- Próximos Agendamentos -->
        <div class="card-dashboard">
            <div class="card-header-dashboard">
                <h5><i class="bi bi-calendar-event"></i> Próximos Agendamentos</h5>
            </div>
            <div class="card-body-dashboard">
                <?php if (count($proximos_agendamentos) > 0): ?>
                    <?php foreach ($proximos_agendamentos as $agendamento): ?>
                        <div class="agendamento-item">
                            <div class="agendamento-animal">🐾 <?php echo htmlspecialchars($agendamento['nome_animal']); ?></div>
                            <div class="agendamento-servico"><?php echo htmlspecialchars($agendamento['nome_servico']); ?></div>
                            <div class="agendamento-data">
                                <i class="bi bi-calendar3"></i>
                                <?php 
                                    $data = new DateTime($agendamento['data_agendamento']);
                                    echo $data->format('d/m/Y \à\s H:i');
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <a href="agendamentos.php" class="btn-acao btn-acao-secundario">Ver Todos os Agendamentos</a>
                <?php else: ?>
                    <div class="vazio-mensagem">
                        <div class="vazio-icone">📅</div>
                        <p>Você não tem agendamentos futuros.</p>
                        <a href="agendamentos.php" class="btn-acao">Agendar Atendimento</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="card-dashboard">
            <div class="card-header-dashboard">
                <h5><i class="bi bi-lightning-fill"></i> Ações Rápidas</h5>
            </div>
            <div class="card-body-dashboard">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                    <a href="animais.php?acao=novo" class="btn-acao">+ Novo Animal</a>
                    <a href="agendamentos.php?acao=novo" class="btn-acao">+ Novo Agendamento</a>
                    <a href="perfil.php" class="btn-acao btn-acao-secundario">Editar Perfil</a>
                    <a href="historico.php" class="btn-acao btn-acao-secundario">Ver Histórico</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
