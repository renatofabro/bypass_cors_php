<?php
/**
 * Proxy PHP para contornar problemas de CORS
 * Uso: cors-proxy.php?url=http://localhost:8787/health
 */

// Headers CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json');

// Responde a requisições OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Verifica se a URL foi fornecida
if (!isset($_GET['url'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parâmetro URL é obrigatório']);
    exit();
}

$url = $_GET['url'];

// Validação básica da URL
if (!filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    echo json_encode(['error' => 'URL inválida']);
    exit();
}

// Lista de URLs permitidas (adicione suas URLs aqui por segurança)
$allowed_hosts = [
    'localhost',
    '127.0.0.1',
    '54.184.117.201', // Exemplo de IP
    // Adicione seus hosts permitidos aqui
];

$parsed_url = parse_url($url);
$host = $parsed_url['host'];

// Verifica se o host está na lista permitida (opcional - remova se quiser permitir qualquer host)
/*
if (!in_array($host, $allowed_hosts)) {
    http_response_code(403);
    echo json_encode(['error' => 'Host não permitido']);
    exit();
}
*/

try {
    // Configuração do contexto para requisições HTTPS
    $context_options = [
        'http' => [
            'method' => $_SERVER['REQUEST_METHOD'],
            'timeout' => 30,
            'follow_location' => true,
            'max_redirects' => 3,
            'user_agent' => 'PHP-CORS-Proxy/1.0'
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];

    // Adiciona headers se necessário
    $headers = [];
    
    // Copia alguns headers da requisição original
    $copy_headers = ['Content-Type', 'Authorization', 'X-Requested-With'];
    foreach ($copy_headers as $header) {
        $header_key = 'HTTP_' . strtoupper(str_replace('-', '_', $header));
        if (isset($_SERVER[$header_key])) {
            $headers[] = $header . ': ' . $_SERVER[$header_key];
        }
    }

    if (!empty($headers)) {
        $context_options['http']['header'] = implode("\r\n", $headers);
    }

    // Adiciona corpo da requisição para POST/PUT
    if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'PATCH'])) {
        $input = file_get_contents('php://input');
        if ($input) {
            $context_options['http']['content'] = $input;
        }
    }

    $context = stream_context_create($context_options);
    
    // Faz a requisição
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        $error = error_get_last();
        http_response_code(500);
        echo json_encode([
            'error' => 'Erro ao fazer requisição',
            'details' => $error['message'] ?? 'Erro desconhecido'
        ]);
        exit();
    }

    // Verifica se é JSON válido
    $json_data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        // É JSON válido, retorna como JSON
        echo $response;
    } else {
        // Não é JSON, retorna como texto
        header('Content-Type: text/plain');
        echo $response;
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Exceção capturada',
        'message' => $e->getMessage()
    ]);
}
?>
