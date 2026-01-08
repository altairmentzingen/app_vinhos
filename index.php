<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Vinhos - Bem-vindo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            width: 100%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 60px;
            color: white;
        }
        
        .header h1 {
            font-size: 3em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .areas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .area-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }
        
        .area-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        
        .area-header {
            padding: 40px 30px;
            text-align: center;
            color: white;
            font-weight: 600;
        }
        
        .area-cliente .area-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .area-admin .area-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .area-icon {
            font-size: 3em;
            margin-bottom: 10px;
        }
        
        .area-title {
            font-size: 1.5em;
            margin-bottom: 5px;
        }
        
        .area-subtitle {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        .area-content {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .area-description {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
            flex: 1;
        }
        
        .area-features {
            list-style: none;
            margin-bottom: 20px;
        }
        
        .area-features li {
            padding: 8px 0;
            color: #555;
            border-bottom: 1px solid #eee;
        }
        
        .area-features li:last-child {
            border-bottom: none;
        }
        
        .area-features li:before {
            content: "✓ ";
            color: #667eea;
            font-weight: bold;
            margin-right: 8px;
        }
        
        .btn-enter {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }
        
        .area-admin .btn-enter {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .btn-enter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        
        footer {
            text-align: center;
            margin-top: 60px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9em;
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2em;
            }
            
            .areas {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍷 Sistema de Vinhos</h1>
            <p>Descubra harmonizações perfeitas ou gerencie seu estoque</p>
        </div>
        
        <div class="areas">
            <!-- Área do Cliente -->
            <a href="public/index.php" class="area-card area-cliente">
                <div class="area-header">
                    <div class="area-icon">🍇</div>
                    <div class="area-title">Descobrir Harmonizações</div>
                    <div class="area-subtitle">Área do Cliente</div>
                </div>
                <div class="area-content">
                    <p class="area-description">
                        Explore nossa seleção de vinhos e encontre as harmonizações perfeitas para suas refeições.
                    </p>
                    <ul class="area-features">
                        <li>Filtros por tipo de prato</li>
                        <li>Detalhes completos dos vinhos</li>
                        <li>Vídeos de harmonização</li>
                        <li>Carrinho via WhatsApp</li>
                    </ul>
                    <button class="btn-enter">Acessar →</button>
                </div>
            </a>
            
            <!-- Área Administrativa -->
            <a href="admin/index.php" class="area-card area-admin">
                <div class="area-header">
                    <div class="area-icon">⚙️</div>
                    <div class="area-title">Administração</div>
                    <div class="area-subtitle">Gestão de Estoque e Pedidos</div>
                </div>
                <div class="area-content">
                    <p class="area-description">
                        Gerencie seu estoque de vinhos, harmonizações, preços e pedidos de clientes PJ.
                    </p>
                    <ul class="area-features">
                        <li>Cadastro de vinhos</li>
                        <li>Gestão de harmonizações</li>
                        <li>Controle de preços</li>
                        <li>Pedidos de clientes</li>
                    </ul>
                    <button class="btn-enter">Acessar →</button>
                </div>
            </a>
        </div>
        
        <footer>
            <p>© 2026 Sistema de Vinhos - Desenvolvido com ❤️</p>
        </footer>
    </div>
</body>
</html>
