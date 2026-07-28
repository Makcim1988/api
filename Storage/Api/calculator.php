<?php
    
// --- CORS заголовки ---
header("Access-Control-Allow-Origin: *");
header('Access-Control-Allow-Headers: *');
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Max-Age: 86400");

// --- Обработка preflight (OPTIONS) ---
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// --- Разрешаем только POST ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode([
        'success' => false,
        'error'   => 'Method Not Allowed. Use POST only.'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

header('Content-Type: application/json; charset=utf-8');

// --- Получаем и парсим JSON ---
$input = file_get_contents('php://input');
if (empty($input)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'No POST data received'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

$data = json_decode($input, true);
if (!is_array($data) || !isset($data['a']) || !isset($data['b']) || !isset($data['operation'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'Missing required parameters: a, b, operation'
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// --- Вычисления ---
$a = floatval($data['a']);
$b = floatval($data['b']);
$op = $data['operation'];
$result = null;

switch ($op) {
    case '+': $result = $a + $b; break;
    case '-': $result = $a - $b; break;
    case '*': $result = $a * $b; break;
    case '/':
        if ($b == 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Division by zero'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $result = $a / $b;
        break;
    default:
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error'   => 'Unsupported operation'
        ], JSON_UNESCAPED_UNICODE);
        exit();
}

$response = [
    'success'   => true,
    'a'         => $a,
    'b'         => $b,
    'operation' => $op,
    'result'    => $result,
    'timestamp' => date('c')
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

?>
   
