<?php
require_once '../../config.php';
require_once '../../classes/Vinho.php';

$vinhoObj = new Vinho($conn);

$vinho_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$vinho = $vinhoObj->getById($vinho_id);

if (!$vinho) {
    header('Location: lista.php');
    exit;
}

// Processar deleção
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($vinhoObj->delete($vinho_id)) {
        header('Location: lista.php?deletado=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Vinho - Painel Administrativo</title>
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
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .modal {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .modal-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }
        
        h1 {
            font-size: 1.8em;
            color: #dc3545;
            margin-bottom: 10px;
        }
        
        .modal-message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .vinho-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .vinho-info p {
            margin-bottom: 8px;
        }
        
        .vinho-info strong {
            color: #1a1a2e;
        }
        
        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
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
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(220, 53, 69, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(108, 117, 125, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="modal">
            <div class="modal-icon">⚠️</div>
            <h1>Deletar Vinho?</h1>
            <p class="modal-message">
                Tem certeza que deseja deletar este vinho? Esta ação não pode ser desfeita.
            </p>
            
            <div class="vinho-info">
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($vinho['nome']); ?></p>
                <p><strong>Tipo:</strong> <?php echo htmlspecialchars($vinho['tipo']); ?></p>
                <p><strong>Produtor:</strong> <?php echo htmlspecialchars($vinho['produtor'] ?? '-'); ?></p>
                <p><strong>Estoque:</strong> <?php echo $vinho['estoque']; ?> garrafas</p>
            </div>
            
            <form method="POST" style="display: inline;">
                <div class="actions">
                    <button type="submit" class="btn btn-danger">🗑️ Deletar</button>
                    <a href="lista.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
