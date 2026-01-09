<?php
require_once '../../config.php';
require_once '../../classes/Harmonizacao.php';

$harmonizacaoObj = new Harmonizacao($conn);

$harmonizacao_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$harmonizacao = $harmonizacaoObj->getById($harmonizacao_id);

if (!$harmonizacao) {
    header('Location: lista.php');
    exit;
}

$erro = '';
$sucesso = '';

// Lista de ícones disponíveis
$icones = ['🍽️', '🥩', '🍗', '🧀', '🍝', '🦐', '🍰', '🥂', '🌶️', '🥗', '🍖', '🦪', '🍜', '🥘', '🧆'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'nome' => $_POST['nome'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'icone' => $_POST['icone'] ?? '🍽️',
        'ordem' => (int)($_POST['ordem'] ?? 0)
    ];
    
    if (empty($dados['nome'])) {
        $erro = 'Nome é obrigatório!';
    } else {
        if ($harmonizacaoObj->update($harmonizacao_id, $dados)) {
            $sucesso = 'Harmonização atualizada com sucesso!';
            $harmonizacao = $harmonizacaoObj->getById($harmonizacao_id);
        } else {
            $erro = 'Erro ao atualizar harmonização. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Harmonização - Painel Administrativo</title>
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
            max-width: 700px;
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
        
        .icon-selector {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        
        .icon-btn {
            padding: 15px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.8em;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .icon-btn:hover {
            border-color: #667eea;
            background: #f8f9fa;
        }
        
        .icon-btn.selected {
            border-color: #667eea;
            background: #f0f0f0;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
    </style>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="../index.php">Dashboard</a> > <a href="lista.php">Harmonizações</a> > <span>Editar</span>
        </div>
        
        <header>
            <h1>🍽️ Editar Harmonização</h1>
        </header>
        
        <div class="form-container">
            <?php if ($erro): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <?php if ($sucesso): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="nome">Nome da Harmonização <span class="required">*</span></label>
                    <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($harmonizacao['nome']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($harmonizacao['descricao'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Ícone <span class="required">*</span></label>
                    <input type="hidden" id="icone" name="icone" value="<?php echo htmlspecialchars($harmonizacao['icone']); ?>">
                    <div class="icon-selector">
                        <?php foreach ($icones as $icone): ?>
                            <button type="button" class="icon-btn <?php echo $icone === $harmonizacao['icone'] ? 'selected' : ''; ?>" 
                                    onclick="selecionarIcone('<?php echo $icone; ?>', this)">
                                <?php echo $icone; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="ordem">Ordem de Exibição</label>
                    <input type="number" id="ordem" name="ordem" min="0" value="<?php echo $harmonizacao['ordem']; ?>">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Atualizar Harmonização</button>
                    <a href="lista.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function selecionarIcone(icone, element) {
            event.preventDefault();
            
            // Remover seleção anterior
            document.querySelectorAll('.icon-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            
            // Adicionar seleção nova
            element.classList.add('selected');
            document.getElementById('icone').value = icone;
        }
    </script>
</body>
</html>
