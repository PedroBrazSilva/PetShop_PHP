<?php
session_start();
require 'bd.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$pdo = obterConexao();

// Obter histórico de atendimentos realizados
$stmt = $pdo->prepare('
    SELECT a.*, an.nome as nome_animal, an.especie, s.nome as nome_servico
    FROM agendamentos a
    JOIN animais an ON a.animal_id = an.id
    JOIN servicos s ON a.servico_id = s.id
    WHERE a.usuario_id = ? AND a.status = "completed" AND a.data_agendamento <= datetime("now")
    ORDER BY a.data_agendamento DESC
');
$stmt->execute([$usuario_id]);
$historico = $stmt->fetchAll();

// Estatísticas
$total_atendimentos = count($historico);

$stmt = $pdo->prepare('
    SELECT COUNT(DISTINCT animal_id) as total_animais_atendidos
    FROM agendamentos
    WHERE usuario_id = ? AND status = "completed"
');
$stmt->execute([$usuario_id]);
$stats = $stmt->fetch();
$total_animais_atendidos = $stats['total_animais_atendidos'] ?? 0;

// Serviços mais utilizados
$stmt = $pdo->prepare('
    SELECT s.nome, COUNT(*) as total
    FROM agendamentos a
    JOIN servicos s ON a.servico_id = s.id
    WHERE a.usuario_id = ? AND a.status = "completed"
    GROUP BY s.id
    ORDER BY total DESC
    LIMIT 5
');
$stmt->execute([$usuario_id]);
$servicos_populares = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Atendimentos - PetShop Manus</title>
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
            max-width: 1000px;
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

        .card-pagina {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(139, 92, 246, 0.1);
            overflow: hidden;
            margin-bottom: 24px;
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

        .card-body-pagina {
            padding: 30px;
        }

        .atendimento-item {
            padding: 16px;
            border-left: 4px solid #d4a5d4;
            background: rgba(212, 165, 212, 0.05);
            border-radius: 6px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .atendimento-item:hover {
            background: rgba(212, 165, 212, 0.1);
            border-left-color: #8b5cf6;
        }

        .atendimento-servico {
            font-weight: 600;
            color: #6b5b95;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .atendimento-info {
            font-size: 13px;
            color: #8b7ba8;
            margin-bottom: 4px;
        }

        .atendimento-data {
            font-size: 12px;
            color: #a89bb9;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .servico-popular-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        }

        .servico-popular-item:last-child {
            border-bottom: none;
        }

        .servico-nome {
            color: #6b5b95;
            font-weight: 500;
            font-size: 13px;
        }

        .servico-badge {
            background: linear-gradient(135deg, #8b5cf6 0%, #d4a5d4 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .vazio-mensagem {
            text-align: center;
            padding: 60px 20px;
            color: #a89bb9;
        }

        .vazio-icone {
            font-size: 64px;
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
                        <a class="nav-link" href="perfil.php">Perfil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="animais.php">Meus Animais</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="agendamentos.php">Agendamentos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ativo" href="historico.php">Histórico</a>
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
        <h1 class="secao-titulo">Histórico de Atendimentos</h1>

        <!-- Estatísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-numero"><?php echo $total_atendimentos; ?></div>
                <div class="stat-label">Atendimentos Realizados</div>
            </div>
            <div class="stat-card">
                <div class="stat-numero"><?php echo $total_animais_atendidos; ?></div>
                <div class="stat-label">Animais Atendidos</div>
            </div>
        </div>

        <!-- Serviços Populares -->
        <?php if (count($servicos_populares) > 0): ?>
            <div class="card-pagina">
                <div class="card-header-pagina">
                    <h5><i class="bi bi-star-fill"></i> Serviços Mais Utilizados</h5>
                </div>
                <div class="card-body-pagina">
                    <?php foreach ($servicos_populares as $servico): ?>
                        <div class="servico-popular-item">
                            <span class="servico-nome"><?php echo htmlspecialchars($servico['nome']); ?></span>
                            <span class="servico-badge"><?php echo $servico['total']; ?> vezes</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Histórico de Atendimentos -->
        <div class="card-pagina">
            <div class="card-header-pagina">
                <h5><i class="bi bi-clock-history"></i> Atendimentos Realizados</h5>
            </div>
            <div class="card-body-pagina">
                <?php if (count($historico) > 0): ?>
                    <?php foreach ($historico as $atendimento): ?>
                        <div class="atendimento-item">
                            <div class="atendimento-servico">✅ <?php echo htmlspecialchars($atendimento['nome_servico']); ?></div>
                            <div class="atendimento-info"><strong>Animal:</strong> <?php echo htmlspecialchars($atendimento['nome_animal']); ?> (<?php echo htmlspecialchars($atendimento['especie']); ?>)</div>
                            <div class="atendimento-data">
                                <i class="bi bi-calendar3"></i>
                                <?php 
                                    $data = new DateTime($atendimento['data_agendamento']);
                                    echo $data->format('d/m/Y \à\s H:i');
                                ?>
                            </div>
                            <?php if ($atendimento['notas']): ?>
                                <div class="atendimento-info" style="margin-top: 8px;"><strong>Notas:</strong> <?php echo htmlspecialchars($atendimento['notas']); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="vazio-mensagem">
                        <div class="vazio-icone">📋</div>
                        <p>Você ainda não possui atendimentos realizados.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
