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
$acao = $_GET['acao'] ?? 'listar';
$animal_id = $_GET['id'] ?? null;
$animal = null;

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['acao_form'])) {
        if ($_POST['acao_form'] === 'novo' || $_POST['acao_form'] === 'editar') {
            $nome = trim($_POST['nome'] ?? '');
            $especie = trim($_POST['especie'] ?? '');
            $raca = trim($_POST['raca'] ?? '');
            $idade = intval($_POST['idade'] ?? 0);
            $peso = trim($_POST['peso'] ?? '');
            $notas = trim($_POST['notas'] ?? '');

            if (empty($nome) || empty($especie)) {
                $erro = 'Nome e espécie são obrigatórios.';
            } else {
                try {
                    if ($_POST['acao_form'] === 'novo') {
                        $stmt = $pdo->prepare('
                            INSERT INTO animais (usuario_id, nome, especie, raca, idade, peso, notas)
                            VALUES (?, ?, ?, ?, ?, ?, ?)
                        ');
                        $stmt->execute([$usuario_id, $nome, $especie, $raca, $idade, $peso, $notas]);
                        $sucesso = 'Animal cadastrado com sucesso!';
                    } else {
                        // Verificar se o animal pertence ao usuário
                        $stmt = $pdo->prepare('SELECT usuario_id FROM animais WHERE id = ?');
                        $stmt->execute([$animal_id]);
                        $check = $stmt->fetch();
                        
                        if (!$check || $check['usuario_id'] != $usuario_id) {
                            $erro = 'Animal não encontrado.';
                        } else {
                            $stmt = $pdo->prepare('
                                UPDATE animais 
                                SET nome = ?, especie = ?, raca = ?, idade = ?, peso = ?, notas = ?, atualizado_em = CURRENT_TIMESTAMP
                                WHERE id = ?
                            ');
                            $stmt->execute([$nome, $especie, $raca, $idade, $peso, $notas, $animal_id]);
                            $sucesso = 'Animal atualizado com sucesso!';
                            $acao = 'listar';
                        }
                    }
                } catch (Exception $e) {
                    $erro = 'Erro ao processar: ' . $e->getMessage();
                }
            }
        } elseif ($_POST['acao_form'] === 'deletar') {
            try {
                $stmt = $pdo->prepare('DELETE FROM animais WHERE id = ? AND usuario_id = ?');
                $stmt->execute([$animal_id, $usuario_id]);
                $sucesso = 'Animal removido com sucesso!';
                $acao = 'listar';
            } catch (Exception $e) {
                $erro = 'Erro ao deletar: ' . $e->getMessage();
            }
        }
    }
}

// Obter animal para edição
if ($acao === 'editar' && $animal_id) {
    $stmt = $pdo->prepare('SELECT * FROM animais WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$animal_id, $usuario_id]);
    $animal = $stmt->fetch();
    if (!$animal) {
        $erro = 'Animal não encontrado.';
        $acao = 'listar';
    }
}

// Obter lista de animais
$stmt = $pdo->prepare('SELECT * FROM animais WHERE usuario_id = ? ORDER BY criado_em DESC');
$stmt->execute([$usuario_id]);
$animais = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Animais - PetShop</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .btn-novo {
            background: linear-gradient(135deg, #8b5cf6 0%, #d4a5d4 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-novo:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.3);
            color: white;
            text-decoration: none;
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
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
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

        .animal-card {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(212, 165, 212, 0.05));
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 16px;
            transition: all 0.3s ease;
        }

        .animal-card:hover {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(212, 165, 212, 0.1));
            border-color: #d4a5d4;
        }

        .animal-nome {
            font-size: 16px;
            font-weight: 600;
            color: #6b5b95;
            margin-bottom: 8px;
        }

        .animal-info {
            font-size: 13px;
            color: #8b7ba8;
            margin-bottom: 4px;
        }

        .animal-acoes {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .btn-pequeno {
            background: rgba(139, 92, 246, 0.1);
            color: #6b5b95;
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-pequeno:hover {
            background: rgba(139, 92, 246, 0.15);
            border-color: #8b5cf6;
            color: #6b5b95;
            text-decoration: none;
        }

        .btn-deletar {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-deletar:hover {
            background: rgba(239, 68, 68, 0.15);
            border-color: #dc2626;
            color: #dc2626;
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
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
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
                        <a class="nav-link" href="perfil.php">Perfil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ativo" href="animais.php">Meus Animais</a>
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
        <?php if ($acao === 'listar'): ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; position: relative;">
                <h1 class="secao-titulo" style="margin-bottom: 0;">Meus Animais</h1>
                <a href="?acao=novo" class="btn-novo">+ Novo Animal</a>
            </div>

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

            <?php if (count($animais) > 0): ?>
                <div class="card-pagina">
                    <div class="card-body-pagina">
                        <?php foreach ($animais as $a): ?>
                            <div class="animal-card">
                                <div class="animal-nome">🐾 <?php echo htmlspecialchars($a['nome']); ?></div>
                                <div class="animal-info"><strong>Espécie:</strong> <?php echo htmlspecialchars($a['especie']); ?></div>
                                <div class="animal-info"><strong>Raça:</strong> <?php echo htmlspecialchars($a['raca'] ?? 'Não informada'); ?></div>
                                <div class="animal-info"><strong>Idade:</strong> <?php echo $a['idade'] ?? 'Não informada'; ?> anos</div>
                                <div class="animal-info"><strong>Peso:</strong> <?php echo htmlspecialchars($a['peso'] ?? 'Não informado'); ?></div>
                                <?php if ($a['notas']): ?>
                                    <div class="animal-info"><strong>Notas:</strong> <?php echo htmlspecialchars($a['notas']); ?></div>
                                <?php endif; ?>
                                <div class="animal-acoes">
                                    <a href="?acao=editar&id=<?php echo $a['id']; ?>" class="btn-pequeno">Editar</a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja remover este animal?');">
                                        <input type="hidden" name="acao_form" value="deletar">
                                        <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                        <button type="submit" class="btn-pequeno btn-deletar">Deletar</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card-pagina">
                    <div class="card-body-pagina">
                        <div class="vazio-mensagem">
                            <div class="vazio-icone">🐶</div>
                            <p>Você ainda não cadastrou nenhum animal.</p>
                            <a href="?acao=novo" class="btn-novo" style="margin-top: 16px;">Cadastrar Primeiro Animal</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: // Formulário de novo/editar ?>
            <h1 class="secao-titulo"><?php echo $acao === 'novo' ? 'Novo Animal' : 'Editar Animal'; ?></h1>

            <?php if ($erro): ?>
                <div class="alerta alerta-erro">
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>

            <div class="card-pagina">
                <div class="card-body-pagina">
                    <form method="POST">
                        <input type="hidden" name="acao_form" value="<?php echo $acao; ?>">
                        <?php if ($acao === 'editar'): ?>
                            <input type="hidden" name="id" value="<?php echo $animal['id']; ?>">
                        <?php endif; ?>

                        <div class="form-group-custom">
                            <label for="nome">Nome do Animal *</label>
                            <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($animal['nome'] ?? ''); ?>" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group-custom">
                                <label for="especie">Espécie *</label>
                                <select id="especie" name="especie" class="form-control" required>
                                    <option value="">Selecione</option>
                                    <option value="Cão" <?php echo ($animal['especie'] ?? '') === 'Cão' ? 'selected' : ''; ?>>Cão</option>
                                    <option value="Gato" <?php echo ($animal['especie'] ?? '') === 'Gato' ? 'selected' : ''; ?>>Gato</option>
                                    <option value="Pássaro" <?php echo ($animal['especie'] ?? '') === 'Pássaro' ? 'selected' : ''; ?>>Pássaro</option>
                                    <option value="Coelho" <?php echo ($animal['especie'] ?? '') === 'Coelho' ? 'selected' : ''; ?>>Coelho</option>
                                    <option value="Roedor" <?php echo ($animal['especie'] ?? '') === 'Roedor' ? 'selected' : ''; ?>>Roedor</option>
                                    <option value="Outro" <?php echo ($animal['especie'] ?? '') === 'Outro' ? 'selected' : ''; ?>>Outro</option>
                                </select>
                            </div>

                            <div class="form-group-custom">
                                <label for="raca">Raça</label>
                                <input type="text" id="raca" name="raca" class="form-control" value="<?php echo htmlspecialchars($animal['raca'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group-custom">
                                <label for="idade">Idade (anos)</label>
                                <input type="number" id="idade" name="idade" class="form-control" value="<?php echo $animal['idade'] ?? ''; ?>" min="0" max="100">
                            </div>

                            <div class="form-group-custom">
                                <label for="peso">Peso</label>
                                <input type="text" id="peso" name="peso" class="form-control" value="<?php echo htmlspecialchars($animal['peso'] ?? ''); ?>" placeholder="Ex: 5.5 kg">
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label for="notas">Notas / Observações</label>
                            <textarea id="notas" name="notas" class="form-control" rows="4" placeholder="Informações adicionais sobre o animal..."><?php echo htmlspecialchars($animal['notas'] ?? ''); ?></textarea>
                        </div>

                        <div style="margin-top: 30px;">
                            <button type="submit" class="btn-salvar">
                                <i class="bi bi-check-circle"></i> <?php echo $acao === 'novo' ? 'Cadastrar Animal' : 'Salvar Alterações'; ?>
                            </button>
                            <a href="animais.php" class="btn-cancelar">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
