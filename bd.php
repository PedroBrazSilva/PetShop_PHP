<?php
/**
 * ============================================================
 * bd.php — Conexão com o banco de dados SQLite via PDO
 * ============================================================
 */

define('CAMINHO_BD', __DIR__ . '/petshop.db');

function obterConexao(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO('sqlite:' . CAMINHO_BD);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Criar tabelas se não existirem
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS usuarios (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nome TEXT NOT NULL,
                    email TEXT NOT NULL UNIQUE,
                    senha TEXT NOT NULL,
                    telefone TEXT,
                    endereco TEXT,
                    cidade TEXT,
                    estado TEXT,
                    cep TEXT,
                    foto_perfil TEXT,
                    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
                    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS animais (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    usuario_id INTEGER NOT NULL,
                    nome TEXT NOT NULL,
                    especie TEXT NOT NULL,
                    raca TEXT,
                    idade INTEGER,
                    peso TEXT,
                    foto TEXT,
                    notas TEXT,
                    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
                    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                )
            ");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS servicos (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nome TEXT NOT NULL,
                    descricao TEXT,
                    duracao_minutos INTEGER NOT NULL,
                    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS agendamentos (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    usuario_id INTEGER NOT NULL,
                    animal_id INTEGER NOT NULL,
                    servico_id INTEGER NOT NULL,
                    data_agendamento DATETIME NOT NULL,
                    status TEXT DEFAULT 'agendado',
                    notas TEXT,
                    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
                    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
                    FOREIGN KEY (animal_id) REFERENCES animais(id) ON DELETE CASCADE,
                    FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE CASCADE
                )
            ");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS historico_atendimentos (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    agendamento_id INTEGER NOT NULL UNIQUE,
                    usuario_id INTEGER NOT NULL,
                    animal_id INTEGER NOT NULL,
                    servico_id INTEGER NOT NULL,
                    data_conclusao DATETIME NOT NULL,
                    notas TEXT,
                    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE CASCADE,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
                    FOREIGN KEY (animal_id) REFERENCES animais(id) ON DELETE CASCADE,
                    FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE CASCADE
                )
            ");

            // Inserir serviços padrão se a tabela estiver vazia
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM servicos");
            $resultado = $stmt->fetch();
            
            if ($resultado['total'] == 0) {
                $pdo->exec("
                    INSERT INTO servicos (nome, descricao, duracao_minutos) VALUES
                    ('Banho', 'Banho completo com shampoo e condicionador', 60),
                    ('Tosa', 'Tosa completa e aparação de pelos', 90),
                    ('Banho e Tosa', 'Banho e tosa completos', 120),
                    ('Limpeza de Ouvidos', 'Limpeza e higiene dos ouvidos', 20),
                    ('Corte de Unhas', 'Corte e lixamento de unhas', 15),
                    ('Escovação', 'Escovação e desembaraço de pelos', 45),
                    ('Consulta Veterinária', 'Consulta geral com veterinário', 30),
                    ('Vacinação', 'Aplicação de vacinas', 20)
                ");
            }
        } catch (PDOException $e) {
            die('Erro ao conectar ao banco de dados: ' . $e->getMessage());
        }
    }

    return $pdo;
}
?>
