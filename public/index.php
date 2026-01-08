<?php
require_once '../config.php';
require_once '../classes/Vinho.php';
require_once '../classes/Harmonizacao.php';

$vinhoObj = new Vinho($conn);
$harmonizacaoObj = new Harmonizacao($conn);

$harmonizacoes = $harmonizacaoObj->getAll();
$harmonizacoes_selecionadas = isset($_GET['harmonizacoes']) ? explode(',', $_GET['harmonizacoes']) : [];
$harmonizacoes_selecionadas = array_filter(array_map('intval', $harmonizacoes_selecionadas));

$vinhos = [];
if (!empty($harmonizacoes_selecionadas)) {
    $vinhos = $vinhoObj->getByMultiplesHarmonizacoes($harmonizacoes_selecionadas);
} else {
    $vinhos = $vinhoObj->getAll();
}

// Número do WhatsApp para envio de pedidos (configure aqui)
$whatsapp_numero = '5585999999999'; // Altere para o seu número
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descobrir Harmonizações - Vinhos</title>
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
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }
        
        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            padding: 30px 20px;
            color: white;
            overflow-y: auto;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        
        .sidebar-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .sidebar-header h1 {
            font-size: 1.5em;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            font-size: 0.9em;
            opacity: 0.8;
        }
        
        .harmonizacoes-list {
            margin-bottom: 30px;
        }
        
        .harmonizacoes-list h3 {
            font-size: 0.9em;
            text-transform: uppercase;
            opacity: 0.7;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }
        
        .harmonizacao-btn {
            display: block;
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid transparent;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            margin-bottom: 8px;
            text-align: left;
            transition: all 0.3s ease;
            font-size: 0.95em;
            text-decoration: none;
        }
        
        .harmonizacao-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .harmonizacao-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
        }
        
        .limpar-filtros {
            text-align: center;
            margin-top: 20px;
        }
        
        .btn-limpar {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-limpar:hover {
            background: white;
            color: #333;
        }
        
        .carrinho-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-top: 30px;
            text-align: center;
        }
        
        .carrinho-info .count {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .btn-enviar-whatsapp {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-enviar-whatsapp:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(37, 211, 102, 0.4);
        }
        
        .btn-enviar-whatsapp:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        /* MAIN CONTENT */
        .main {
            padding: 30px;
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .header h2 {
            font-size: 2em;
            margin-bottom: 10px;
            color: #1a1a2e;
        }
        
        .header p {
            color: #666;
            font-size: 1.05em;
        }
        
        .filtros-info {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
            color: #666;
        }
        
        .vinhos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .vinho-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .vinho-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        
        .vinho-imagem {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #d4a574 0%, #a67c52 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            color: white;
            overflow: hidden;
        }
        
        .vinho-imagem img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .vinho-info {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .vinho-nome {
            font-size: 1.1em;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        
        .vinho-tipo {
            display: inline-block;
            background: #f0f0f0;
            color: #666;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            margin-bottom: 10px;
            width: fit-content;
        }
        
        .vinho-detalhes {
            font-size: 0.85em;
            color: #666;
            margin-bottom: 8px;
        }
        
        .vinho-preco {
            font-size: 1.3em;
            color: #667eea;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .vinho-estoque {
            font-size: 0.85em;
            padding: 8px 0;
            margin-bottom: 10px;
        }
        
        .vinho-estoque.disponivel {
            color: #28a745;
        }
        
        .vinho-estoque.indisponivel {
            color: #dc3545;
        }
        
        .vinho-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }
        
        .btn-detalhes {
            flex: 1;
            padding: 10px;
            background: #f0f0f0;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            color: #333;
            transition: all 0.3s ease;
        }
        
        .btn-detalhes:hover {
            background: #e0e0e0;
        }
        
        .btn-video {
            flex: 1;
            padding: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-video:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        }
        
        .btn-video:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .checkbox-vinho {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 24px;
            height: 24px;
            cursor: pointer;
        }
        
        .vinho-card {
            position: relative;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state h2 {
            font-size: 1.8em;
            margin-bottom: 15px;
        }
        
        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #000;
        }
        
        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: fixed;
                left: -280px;
                height: 100vh;
                z-index: 999;
                transition: left 0.3s ease;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .vinhos-grid {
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
                <h1>🍷 Vinhos</h1>
                <p>Descobrir Harmonizações</p>
            </div>
            
            <div class="harmonizacoes-list">
                <h3>Filtrar por Prato</h3>
                <?php foreach ($harmonizacoes as $harmonizacao): 
                    $is_selected = in_array($harmonizacao['id'], $harmonizacoes_selecionadas);
                ?>
                    <button class="harmonizacao-btn <?php echo $is_selected ? 'active' : ''; ?>" 
                            onclick="toggleHarmonizacao(<?php echo $harmonizacao['id']; ?>)">
                        <?php echo $harmonizacao['icone']; ?> <?php echo htmlspecialchars($harmonizacao['nome']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            
            <?php if (!empty($harmonizacoes_selecionadas)): ?>
                <div class="limpar-filtros">
                    <a href="index.php" class="btn-limpar">Limpar Filtros</a>
                </div>
            <?php endif; ?>
            
            <div class="carrinho-info">
                <div class="count" id="carrinho-count">0</div>
                <div>Vinhos Selecionados</div>
                <button class="btn-enviar-whatsapp" id="btn-whatsapp" disabled onclick="enviarWhatsApp()">
                    📱 Enviar via WhatsApp
                </button>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main class="main">
            <div class="header">
                <h2>🍇 Descobrir Vinhos</h2>
                <p>Selecione os pratos que deseja harmonizar e encontre os vinhos perfeitos</p>
            </div>
            
            <?php if (!empty($harmonizacoes_selecionadas)): ?>
                <div class="filtros-info">
                    Mostrando vinhos que combinam com <strong><?php echo count($harmonizacoes_selecionadas); ?></strong> 
                    seleção(ões). Você pode selecionar até 3 combinações.
                </div>
            <?php endif; ?>
            
            <div class="vinhos-grid">
                <?php if (count($vinhos) > 0): ?>
                    <?php foreach ($vinhos as $vinho): 
                        $harmonizacoes_vinho = $vinhoObj->getHarmonizacoes($vinho['id']);
                        $youtube_id = extrairYoutubeId($vinho['video_url'] ?? '');
                    ?>
                        <div class="vinho-card">
                            <input type="checkbox" class="checkbox-vinho" data-vinho-id="<?php echo $vinho['id']; ?>" 
                                   data-vinho-nome="<?php echo htmlspecialchars($vinho['nome']); ?>" 
                                   onchange="atualizarCarrinho()">
                            
                            <div class="vinho-imagem">
                                <?php if ($vinho['imagem_url']): ?>
                                    <img src="<?php echo htmlspecialchars($vinho['imagem_url']); ?>" alt="<?php echo htmlspecialchars($vinho['nome']); ?>">
                                <?php else: ?>
                                    🍷
                                <?php endif; ?>
                            </div>
                            
                            <div class="vinho-info">
                                <div class="vinho-nome"><?php echo htmlspecialchars($vinho['nome']); ?></div>
                                <span class="vinho-tipo"><?php echo htmlspecialchars($vinho['tipo']); ?></span>
                                
                                <?php if ($vinho['produtor']): ?>
                                    <div class="vinho-detalhes">
                                        <strong>Produtor:</strong> <?php echo htmlspecialchars($vinho['produtor']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($vinho['uva']): ?>
                                    <div class="vinho-detalhes">
                                        <strong>Uva:</strong> <?php echo htmlspecialchars($vinho['uva']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($vinho['exibir_preco'] && $vinho['preco']): ?>
                                    <div class="vinho-preco"><?php echo formatarMoeda($vinho['preco']); ?></div>
                                <?php endif; ?>
                                
                                <div class="vinho-estoque <?php echo $vinho['estoque'] > 0 ? 'disponivel' : 'indisponivel'; ?>">
                                    <?php echo $vinho['estoque'] > 0 ? '✓ Em Estoque' : '✗ Fora de Estoque'; ?>
                                </div>
                                
                                <div class="vinho-actions">
                                    <button class="btn-detalhes" onclick="mostrarDetalhes(<?php echo $vinho['id']; ?>)">
                                        ℹ️ Detalhes
                                    </button>
                                    <?php if ($youtube_id): ?>
                                        <button class="btn-video" onclick="abrirVideo('<?php echo $youtube_id; ?>', '<?php echo htmlspecialchars($vinho['nome']); ?>')">
                                            ▶ Vídeo
                                        </button>
                                    <?php else: ?>
                                        <button class="btn-video" disabled>Sem Vídeo</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <h2>Nenhum vinho encontrado</h2>
                        <p><?php echo !empty($harmonizacoes_selecionadas) ? 'Nenhum vinho combina com todas as seleções. Tente remover uma ou mais categorias.' : 'Nenhum vinho cadastrado no sistema.'; ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <!-- MODAL DE VÍDEO -->
    <div id="videoModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="fecharVideo()">&times;</span>
            <div id="modalBody"></div>
        </div>
    </div>
    
    <script>
        const MAX_HARMONIZACOES = 3;
        const harmonizacoes_selecionadas = <?php echo json_encode($harmonizacoes_selecionadas); ?>;
        const whatsapp_numero = '<?php echo $whatsapp_numero; ?>';
        
        function toggleHarmonizacao(harmonizacao_id) {
            const index = harmonizacoes_selecionadas.indexOf(harmonizacao_id);
            
            if (index > -1) {
                harmonizacoes_selecionadas.splice(index, 1);
            } else {
                if (harmonizacoes_selecionadas.length < MAX_HARMONIZACOES) {
                    harmonizacoes_selecionadas.push(harmonizacao_id);
                } else {
                    alert('Você pode selecionar no máximo ' + MAX_HARMONIZACOES + ' combinações.');
                    return;
                }
            }
            
            const url = harmonizacoes_selecionadas.length > 0 
                ? 'index.php?harmonizacoes=' + harmonizacoes_selecionadas.join(',')
                : 'index.php';
            window.location.href = url;
        }
        
        function atualizarCarrinho() {
            const checkboxes = document.querySelectorAll('.checkbox-vinho:checked');
            document.getElementById('carrinho-count').textContent = checkboxes.length;
            document.getElementById('btn-whatsapp').disabled = checkboxes.length === 0;
        }
        
        function enviarWhatsApp() {
            const checkboxes = document.querySelectorAll('.checkbox-vinho:checked');
            if (checkboxes.length === 0) {
                alert('Selecione pelo menos um vinho!');
                return;
            }
            
            let mensagem = '*Pedido de Vinhos*\n\n';
            checkboxes.forEach(checkbox => {
                mensagem += '• ' + checkbox.dataset.vinhoNome + '\n';
            });
            mensagem += '\nGostaria de mais informações sobre esses vinhos.';
            
            const url = 'https://wa.me/' + whatsapp_numero + '?text=' + encodeURIComponent(mensagem);
            window.open(url, '_blank');
        }
        
        function abrirVideo(videoId, vinhoNome) {
            const html = `
                <h2>${vinhoNome}</h2>
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/${videoId}" allowfullscreen></iframe>
                </div>
            `;
            document.getElementById('modalBody').innerHTML = html;
            document.getElementById('videoModal').style.display = 'block';
        }
        
        function fecharVideo() {
            document.getElementById('videoModal').style.display = 'none';
        }
        
        function mostrarDetalhes(vinhoId) {
            alert('Funcionalidade de detalhes em desenvolvimento!');
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('videoModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
        
        // Inicializar carrinho
        atualizarCarrinho();
    </script>
</body>
</html>
