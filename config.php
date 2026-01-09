<?php
/**
 * Configuração do Banco de Dados
 * Edite os dados abaixo com as credenciais do seu servidor
 */

// Dados de conexão
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vinho_system');

// Criar conexão
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Definir charset
$conn->set_charset("utf8mb4");

// Função auxiliar para sanitizar entrada
function sanitize($input) {
    global $conn;
    return $conn->real_escape_string(trim($input));
}

// Função para formatar moeda
function formatarMoeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// Função para extrair ID do YouTube
function extrairYoutubeId($url) {
    $regexes = [
        '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/',
        '/youtube\.com\/embed\/([^&\n?#]+)/'
    ];
    
    foreach ($regexes as $regex) {
        if (preg_match($regex, $url, $matches)) {
            return $matches[1];
        }
    }
    return null;
}

// Função para gerar número de pedido
function gerarNumeroPedido() {
    return 'PED-' . date('YmdHis') . '-' . rand(1000, 9999);
}
?>
