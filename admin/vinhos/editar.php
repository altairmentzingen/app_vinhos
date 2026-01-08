<?php
require_once '../../config.php';
require_once '../../classes/Vinho.php';
require_once '../../classes/Harmonizacao.php';

$vinhoObj = new Vinho($conn);
$harmonizacaoObj = new Harmonizacao($conn);

$vinho_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$vinho = $vinhoObj->getById($vinho_id);

if (!$vinho) {
    header('Location: lista.php');
    exit;
}

$harmonizacoes = $harmonizacaoObj->getAll();
$harmonizacoes_vinho = $vinhoObj->getHarmonizacoes($vinho_id);
$harmonizacoes_ids = array_column($harmonizacoes_vinho, 'id');

$erro = '';
$sucesso = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'nome' => $_POST['nome'] ?? '',
        'tipo' => $_POST['tipo'] ?? '',
        'uva' => $_POST['uva'] ?? '',
        'produtor' => $_POST['produtor'] ?? '',
        'pais' => $_POST['pais'] ?? '',
        'regiao' => $_POST['regiao'] ?? '',
        'teor_alcoolico' => $_POST['teor_alcoolico'] ?? '',
        'classificacao' => $_POST['classificacao'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'notas_degustacao' => $_POST['notas_degustacao'] ?? '',
        'imagem_url' => $_POST['imagem_url'] ?? '',
        'video_url' => $_POST['video_url'] ?? '',
        'estoque' => $_POST['estoque'] ?? 0,
        'preco' => $_POST['preco'] ?? '',
        'exibir_preco' => isset($_POST['exibir_preco']) ? 1 : 0
    ];
    
    if (empty($dados['nome']) || empty($dados['tipo'])) {
        $erro = 'Nome e Tipo são obrigatórios!';
    } else {
        if ($vinhoObj->update($vinho_id, $dados)) {
            // Atualizar harmonizações
            // Remover todas as harmonizações atuais
            foreach ($harmonizacoes_ids as $h_id) {
                $vinhoObj->removeHarmonizacao($vinho_id, $h_id);
            }
            
            // Adicionar novas harmonizações
            if (isset($_POST['harmonizacoes']) && is_array($_POST['harmonizacoes'])) {
                foreach ($_POST['harmonizacoes'] as $harmonizacao_id) {
                    $vinhoObj->addHarmonizacao($vinho_id, (int)$harmonizacao_id);
                }
            }
            
            $sucesso = 'Vinho atualizado com sucesso!';
            $vinho = $vinhoObj->getById($vinho_id);
            $harmonizacoes_vinho = $vinhoObj->getHarmonizacoes($vinho_id);
            $harmonizacoes_ids = array_column($harmonizacoes_vinho, 'id');
        } else {
            $erro = 'Erro ao atualizar vinho. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vinho - Painel Administrativo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .breadcrumb {
            margin-bottom: 20px;
            color: #666;
            font-size: 0.95em;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
        
        header {
            margin-bottom: 30px;
        }
        
        h1 {
            font-size: 2em;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            font-size: 1.1em;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            color: #1a1a2e;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #1a1a2e;
            font-weight: 600;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95em;
            font-family: inherit;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="url"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }
        
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
        }
        
        .checkbox-item input[type="checkbox"] {
            width: auto;
            margin-right: 10px;
            cursor: pointer;
        }
        
        .checkbox-item label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 0.95em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(108, 117, 125, 0.4);
        }
        
        .required {
            color: #dc3545;
        }
        
        @media (max-width: 768px) {
            .form-row,
            .form-row-3 {
                grid-template-columns: 1fr;
            }
            
            .checkbox-group {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="../index.php">Dashboard</a> > <a href="lista.php">Vinhos</a> > <span>Editar</span>
        </div>
        
        <header>
            <h1>🍷 Editar Vinho</h1>
        </header>
        
        <div class="form-container">
            <?php if ($erro): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <?php if ($sucesso): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <!-- INFORMAÇÕES BÁSICAS -->
                <div class="form-section">
                    <h3>Informações Básicas</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nome">Nome do Vinho <span class="required">*</span></label>
                            <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($vinho['nome']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="tipo">Tipo <span class="required">*</span></label>
                            <select id="tipo" name="tipo" required>
                                <option value="">Selecione um tipo</option>
                                <option value="Tinto" <?php echo $vinho['tipo'] === 'Tinto' ? 'selected' : ''; ?>>Tinto</option>
                                <option value="Branco" <?php echo $vinho['tipo'] === 'Branco' ? 'selected' : ''; ?>>Branco</option>
                                <option value="Rosé" <?php echo $vinho['tipo'] === 'Rosé' ? 'selected' : ''; ?>>Rosé</option>
                                <option value="Espumante" <?php echo $vinho['tipo'] === 'Espumante' ? 'selected' : ''; ?>>Espumante</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="produtor">Produtor</label>
                            <input type="text" id="produtor" name="produtor" value="<?php echo htmlspecialchars($vinho['produtor'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="uva">Uva</label>
                            <input type="text" id="uva" name="uva" value="<?php echo htmlspecialchars($vinho['uva'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label for="teor_alcoolico">Teor Alcoólico (%)</label>
                            <input type="number" id="teor_alcoolico" name="teor_alcoolico" step="0.1" min="0" max="20" value="<?php echo htmlspecialchars($vinho['teor_alcoolico'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="classificacao">Classificação</label>
                            <select id="classificacao" name="classificacao">
                                <option value="">Selecione</option>
                                <option value="Seco" <?php echo $vinho['classificacao'] === 'Seco' ? 'selected' : ''; ?>>Seco</option>
                                <option value="Meio Seco" <?php echo $vinho['classificacao'] === 'Meio Seco' ? 'selected' : ''; ?>>Meio Seco</option>
                                <option value="Suave" <?php echo $vinho['classificacao'] === 'Suave' ? 'selected' : ''; ?>>Suave</option>
                                <option value="Doce" <?php echo $vinho['classificacao'] === 'Doce' ? 'selected' : ''; ?>>Doce</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pais">País</label>
                            <input type="text" id="pais" name="pais" value="<?php echo htmlspecialchars($vinho['pais'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="regiao">Região</label>
                            <input type="text" id="regiao" name="regiao" value="<?php echo htmlspecialchars($vinho['regiao'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="estoque">Estoque (garrafas)</label>
                            <input type="number" id="estoque" name="estoque" min="0" value="<?php echo $vinho['estoque']; ?>">
                        </div>
                    </div>
                </div>
                
                <!-- DESCRIÇÃO E MÍDIA -->
                <div class="form-section">
                    <h3>Descrição e Mídia</h3>
                    
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($vinho['descricao'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="notas_degustacao">Notas de Degustação</label>
                        <textarea id="notas_degustacao" name="notas_degustacao"><?php echo htmlspecialchars($vinho['notas_degustacao'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="imagem_url">URL da Imagem</label>
                            <input type="url" id="imagem_url" name="imagem_url" value="<?php echo htmlspecialchars($vinho['imagem_url'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="video_url">URL do Vídeo (YouTube)</label>
                            <input type="url" id="video_url" name="video_url" value="<?php echo htmlspecialchars($vinho['video_url'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
                
                <!-- PREÇO -->
                <div class="form-section">
                    <h3>Preço</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="preco">Preço de Venda (R$)</label>
                            <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?php echo htmlspecialchars($vinho['preco'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="margin-bottom: 0;">
                                <input type="checkbox" id="exibir_preco" name="exibir_preco" <?php echo $vinho['exibir_preco'] ? 'checked' : ''; ?>>
                                Exibir preço para clientes
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- HARMONIZAÇÕES -->
                <div class="form-section">
                    <h3>Harmonizações</h3>
                    <p style="margin-bottom: 15px; color: #666; font-size: 0.95em;">Selecione os tipos de pratos que este vinho harmoniza:</p>
                    <div class="checkbox-group">
                        <?php foreach ($harmonizacoes as $harmonizacao): ?>
                            <div class="checkbox-item">
                                <input type="checkbox" id="harm_<?php echo $harmonizacao['id']; ?>" name="harmonizacoes[]" value="<?php echo $harmonizacao['id']; ?>" <?php echo in_array($harmonizacao['id'], $harmonizacoes_ids) ? 'checked' : ''; ?>>
                                <label for="harm_<?php echo $harmonizacao['id']; ?>"><?php echo $harmonizacao['icone']; ?> <?php echo htmlspecialchars($harmonizacao['nome']); ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- AÇÕES -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Atualizar Vinho</button>
                    <a href="lista.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
