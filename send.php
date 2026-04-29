<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input') ?: '';
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'bad_json'], JSON_UNESCAPED_UNICODE);
    exit;
}

$configPath = __DIR__ . '/config.php';
$config = is_file($configPath) ? require $configPath : [];

$token = (string)($config['telegram_bot_token'] ?? getenv('TELEGRAM_BOT_TOKEN') ?: '');
$chatId = (string)($config['telegram_chat_id'] ?? getenv('TELEGRAM_CHAT_ID') ?: '');
$fields = is_array($data['fields'] ?? null) ? $data['fields'] : [];

$name = trim((string)($fields['name'] ?? ''));
$phone = trim((string)($fields['phone'] ?? ''));
$message = trim((string)($fields['message'] ?? ''));
$page = trim((string)($data['page'] ?? ''));
$title = trim((string)($data['title'] ?? ''));

if ($phone === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'phone_required'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($token === '' || $chatId === '') {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'telegram_not_configured'], JSON_UNESCAPED_UNICODE);
    exit;
}

$text = "Новая заявка с сайта transmission-mos.ru\n\n";
$text .= "Имя: " . ($name !== '' ? $name : 'не указано') . "\n";
$text .= "Телефон: " . $phone . "\n";
$text .= "Сообщение: " . ($message !== '' ? $message : '-') . "\n\n";
$text .= "Страница: " . ($title !== '' ? $title : '-') . "\n";
$text .= "URL: " . ($page !== '' ? $page : '-');

$payload = json_encode([
    'chat_id' => $chatId,
    'text' => $text,
    'disable_web_page_preview' => true,
], JSON_UNESCAPED_UNICODE);

$url = 'https://api.telegram.org/bot' . $token . '/sendMessage';
$response = false;
$error = '';
$status = 0;

if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
} else {
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => $payload,
            'timeout' => 20,
        ],
    ]);
    $response = @file_get_contents($url, false, $context);
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $status = (int)$m[1];
    }
    if ($response === false) {
        $error = 'http_request_failed';
    }
}

if ($response === false || $status < 200 || $status >= 300) {
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'telegram_failed',
        'status' => $status,
        'details' => $error,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
