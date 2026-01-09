<?php
require_once '../../config.php';
require_once '../../classes/Harmonizacao.php';

$harmonizacaoObj = new Harmonizacao($conn);
$harmonizacoes = $harmonizacaoObj->getAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harmonizações - Painel Administrativo</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        h1 {
            font-size: 2em;
            color: #1a1a2e;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.4);
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        
        .card-icon {
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 1.2em;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        
        .card-desc {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 15px;
            min-height: 40px;
        }
        
        .card-actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-small {
            flex: 1;
            padding: 8px 12px;
            font-size: 0.85em;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
        }
        
        .btn-edit:hover {
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="../index.php">Dashboard</a> > <span>Harmonizações</span>
        </div>
        
        <header>
            <h1>🍽️ Harmonizações</h1>
            <a href="novo.php" class="btn">+ Nova Harmonização</a>
        </header>
        
        <?php if (count($harmonizacoes) > 0): ?>
            <div class="grid">
                <?php foreach ($harmonizacoes as $harmonizacao): ?>
                    <div class="card">
                        <div class="card-icon"><?php echo $harmonizacao['icone']; ?></div>
                        <div class="card-title"><?php echo htmlspecialchars($harmonizacao['nome']); ?></div>
                        <div class="card-desc"><?php echo htmlspecialchars($harmonizacao['descricao'] ?? 'Sem descrição'); ?></div>
                        <div class="card-actions">
                            <a href="editar.php?id=<?php echo $harmonizacao['id']; ?>" class="btn-small btn-edit">Editar</a>
                            <a href="deletar.php?id=<?php echo $harmonizacao['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Tem certeza?');">Deletar</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>Nenhuma harmonização cadastrada</h2>
                <p>Comece adicionando uma nova harmonização ao sistema.</p>
                <a href="novo.php" class="btn" style="margin-top: 20px;">+ Adicionar Harmonização</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
