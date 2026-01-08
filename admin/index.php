<?php
require_once '../config.php';
require_once '../classes/Vinho.php';
require_once '../classes/Harmonizacao.php';
require_once '../classes/ClientePJ.php';
require_once '../classes/Pedido.php';

$vinhoObj = new Vinho($conn);
$harmonizacaoObj = new Harmonizacao($conn);
$clienteObj = new ClientePJ($conn);
$pedidoObj = new Pedido($conn);

// Estatísticas
$total_vinhos = count($vinhoObj->getAll());
$total_harmonizacoes = count($harmonizacaoObj->getAll());
$total_clientes = count($clienteObj->getAll());
$pedidos = $pedidoObj->getAll();
$total_pedidos = count($pedidos);

// Calcular estoque total
$result = $conn->query("SELECT SUM(estoque) as total FROM vinhos WHERE ativo = TRUE");
$row = $result->fetch_assoc();
$estoque_total = $row['total'] ?? 0;

// Calcular valor total de estoque
$result = $conn->query("SELECT SUM(estoque * preco) as valor FROM vinhos WHERE ativo = TRUE AND preco IS NOT NULL");
$row = $result->fetch_assoc();
$valor_estoque = $row['valor'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Sistema de Vinhos</title>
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
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        
        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            padding: 30px 20px;
            color: white;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
        }
        
        .sidebar-header h1 {
            font-size: 1.3em;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            font-size: 0.8em;
            opacity: 0.7;
        }
        
        .menu {
            list-style: none;
        }
        
        .menu-item {
            margin-bottom: 10px;
        }
        
        .menu-link {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.95em;
        }
        
        .menu-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .menu-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-weight: 600;
        }
        
        .menu-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        .menu-section-title {
            font-size: 0.8em;
            text-transform: uppercase;
            opacity: 0.6;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .logout-link {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        /* MAIN CONTENT */
        .main {
            padding: 40px;
        }
        
        .header {
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: #1a1a2e;
        }
        
        .header p {
            color: #666;
            font-size: 1.05em;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #667eea;
        }
        
        .stat-card.clientes {
            border-left-color: #28a745;
        }
        
        .stat-card.harmonizacoes {
            border-left-color: #ffc107;
        }
        
        .stat-card.estoque {
            border-left-color: #17a2b8;
        }
        
        .stat-card.valor {
            border-left-color: #dc3545;
        }
        
        .stat-value {
            font-size: 2.5em;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.95em;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .action-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        
        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        
        .action-icon {
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .action-title {
            font-size: 1.1em;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a1a2e;
        }
        
        .action-desc {
            font-size: 0.85em;
            color: #666;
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
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            box-shadow: 0 6px 12px rgba(108, 117, 125, 0.4);
        }
        
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: fixed;
                left: -250px;
                height: 100vh;
                z-index: 999;
                transition: left 0.3s ease;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .header h1 {
                font-size: 1.8em;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h1>⚙️ Admin</h1>
                <p>Painel de Controle</p>
            </div>
            
            <ul class="menu">
                <li class="menu-item">
                    <a href="index.php" class="menu-link active">📊 Dashboard</a>
                </li>
            </ul>
            
            <div class="menu-section">
                <div class="menu-section-title">Gestão de Estoque</div>
                <ul class="menu">
                    <li class="menu-item">
                        <a href="vinhos/lista.php" class="menu-link">🍷 Vinhos</a>
                    </li>
                    <li class="menu-item">
                        <a href="harmonizacoes/lista.php" class="menu-link">🍽️ Harmonizações</a>
                    </li>
                </ul>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">Gestão Comercial</div>
                <ul class="menu">
                    <li class="menu-item">
                        <a href="clientes/lista.php" class="menu-link">👥 Clientes PJ</a>
                    </li>
                    <li class="menu-item">
                        <a href="pedidos/lista.php" class="menu-link">📦 Pedidos</a>
                    </li>
                </ul>
            </div>
            
            <div class="logout-link">
                <a href="../index.php" class="menu-link">🏠 Voltar ao Início</a>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main class="main">
            <div class="header">
                <h1>📊 Dashboard</h1>
                <p>Bem-vindo ao painel administrativo do sistema de vinhos</p>
            </div>
            
            <!-- ESTATÍSTICAS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $total_vinhos; ?></div>
                    <div class="stat-label">Vinhos Cadastrados</div>
                </div>
                
                <div class="stat-card clientes">
                    <div class="stat-value"><?php echo $total_clientes; ?></div>
                    <div class="stat-label">Clientes PJ</div>
                </div>
                
                <div class="stat-card harmonizacoes">
                    <div class="stat-value"><?php echo $total_harmonizacoes; ?></div>
                    <div class="stat-label">Tipos de Harmonização</div>
                </div>
                
                <div class="stat-card estoque">
                    <div class="stat-value"><?php echo $estoque_total; ?></div>
                    <div class="stat-label">Garrafas em Estoque</div>
                </div>
                
                <div class="stat-card valor">
                    <div class="stat-value"><?php echo formatarMoeda($valor_estoque); ?></div>
                    <div class="stat-label">Valor do Estoque</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-value"><?php echo $total_pedidos; ?></div>
                    <div class="stat-label">Pedidos Registrados</div>
                </div>
            </div>
            
            <!-- AÇÕES RÁPIDAS -->
            <h2 style="margin-bottom: 20px; color: #1a1a2e;">Ações Rápidas</h2>
            <div class="actions-grid">
                <a href="vinhos/novo.php" class="action-card">
                    <div class="action-icon">➕</div>
                    <div class="action-title">Novo Vinho</div>
                    <div class="action-desc">Adicionar um novo vinho ao estoque</div>
                </a>
                
                <a href="harmonizacoes/lista.php" class="action-card">
                    <div class="action-icon">🍽️</div>
                    <div class="action-title">Harmonizações</div>
                    <div class="action-desc">Gerenciar tipos de pratos</div>
                </a>
                
                <a href="clientes/lista.php" class="action-card">
                    <div class="action-icon">👥</div>
                    <div class="action-title">Clientes</div>
                    <div class="action-desc">Cadastrar novo cliente PJ</div>
                </a>
                
                <a href="pedidos/lista.php" class="action-card">
                    <div class="action-icon">📦</div>
                    <div class="action-title">Pedidos</div>
                    <div class="action-desc">Acompanhar pedidos dos clientes</div>
                </a>
            </div>
        </main>
    </div>
</body>
</html>
