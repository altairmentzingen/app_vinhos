<?php
require_once '../../config.php';
require_once '../../classes/Vinho.php';

$vinhoObj = new Vinho($conn);
$filtro = isset($_GET['filtro']) ? sanitize($_GET['filtro']) : '';
$vinhos = $vinhoObj->getAll($filtro);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Vinhos - Painel Administrativo</title>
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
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
        
        .search-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 10px;
        }
        
        .search-box input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95em;
        }
        
        .search-box button {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .table-container {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
            border-bottom: 2px solid #ddd;
        }
        
        th {
            padding: 15px;
            text-align: left;
            color: #1a1a2e;
            font-weight: 600;
            white-space: nowrap;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }
        
        .badge-tinto {
            background: #d4a5a5;
            color: #5c2e2e;
        }
        
        .badge-branco {
            background: #e8e4c4;
            color: #5c5c2e;
        }
        
        .badge-rose {
            background: #e8c4d4;
            color: #5c2e3e;
        }
        
        .badge-espumante {
            background: #d4e8c4;
            color: #2e5c2e;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-small {
            padding: 8px 16px;
            font-size: 0.85em;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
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
        
        .breadcrumb {
            margin-bottom: 20px;
            color: #666;
            font-size: 0.95em;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="../index.php">Dashboard</a> > <span>Vinhos</span>
        </div>
        
        <header>
            <h1>🍷 Lista de Vinhos</h1>
            <a href="novo.php" class="btn">+ Novo Vinho</a>
        </header>
        
        <div class="search-box">
            <form method="GET" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="filtro" placeholder="Buscar por nome, uva ou tipo..." value="<?php echo htmlspecialchars($filtro); ?>">
                <button type="submit">Buscar</button>
                <?php if ($filtro): ?>
                    <a href="lista.php" class="btn" style="text-decoration: none;">Limpar</a>
                <?php endif; ?>
            </form>
        </div>
        
        <?php if (count($vinhos) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Produtor</th>
                            <th>Tipo</th>
                            <th>Classificação</th>
                            <th>Teor Alc.</th>
                            <th>Estoque</th>
                            <th>Preço</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vinhos as $vinho): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($vinho['nome']); ?></strong></td>
                                <td><?php echo htmlspecialchars($vinho['produtor'] ?? '-'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower(str_replace('á', 'a', $vinho['tipo'])); ?>">
                                        <?php echo htmlspecialchars($vinho['tipo']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($vinho['classificacao'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($vinho['teor_alcoolico'] ? $vinho['teor_alcoolico'] . '%' : '-'); ?></td>
                                <td><strong><?php echo $vinho['estoque']; ?></strong></td>
                                <td><?php echo $vinho['preco'] ? formatarMoeda($vinho['preco']) : '-'; ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="editar.php?id=<?php echo $vinho['id']; ?>" class="btn-small btn-edit">Editar</a>
                                        <a href="deletar.php?id=<?php echo $vinho['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Tem certeza que deseja deletar este vinho?');">Deletar</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>Nenhum vinho encontrado</h2>
                <p>Comece adicionando um novo vinho ao sistema.</p>
                <a href="novo.php" class="btn" style="margin-top: 20px;">+ Adicionar Vinho</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
