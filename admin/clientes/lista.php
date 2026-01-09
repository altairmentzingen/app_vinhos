<?php
require_once '../../config.php';
require_once '../../classes/ClientePJ.php';

$clienteObj = new ClientePJ($conn);
$filtro = isset($_GET['filtro']) ? sanitize($_GET['filtro']) : '';
$clientes = $clienteObj->getAll($filtro);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes PJ - Painel Administrativo</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="breadcrumb">
            <a href="../index.php">Dashboard</a> > <span>Clientes PJ</span>
        </div>
        
        <header>
            <h1>👥 Clientes PJ</h1>
            <a href="novo.php" class="btn">+ Novo Cliente</a>
        </header>
        
        <div class="search-box">
            <form method="GET" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="filtro" placeholder="Buscar por razão social, nome fantasia ou CNPJ..." value="<?php echo htmlspecialchars($filtro); ?>">
                <button type="submit">Buscar</button>
                <?php if ($filtro): ?>
                    <a href="lista.php" class="btn" style="text-decoration: none;">Limpar</a>
                <?php endif; ?>
            </form>
        </div>
        
        <?php if (count($clientes) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Razão Social</th>
                            <th>Nome Fantasia</th>
                            <th>CNPJ</th>
                            <th>Cidade</th>
                            <th>Contato</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($cliente['razao_social']); ?></strong></td>
                                <td><?php echo htmlspecialchars($cliente['nome_fantasia'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($cliente['cnpj']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['cidade'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($cliente['contato_principal'] ?? '-'); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="editar.php?id=<?php echo $cliente['id']; ?>" class="btn-small btn-edit">Editar</a>
                                        <a href="deletar.php?id=<?php echo $cliente['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Tem certeza que deseja deletar este cliente?');">Deletar</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>Nenhum cliente encontrado</h2>
                <p>Comece adicionando um novo cliente PJ ao sistema.</p>
                <a href="novo.php" class="btn" style="margin-top: 20px;">+ Adicionar Cliente</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
