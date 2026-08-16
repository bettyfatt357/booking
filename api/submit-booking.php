<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

function requestValue(string $key, int $maxLength = 2000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return trim(mb_substr($value, 0, $maxLength));
}

$fields = [
    'name', 'age', 'phone', 'occupation', 'referral', 'idVerified',
    'unsafeBehavior', 'emergencyContact', 'hygiene', 'healthConcerns',
    'description', 'additionalNotes', 'underInfluence', 'duration',
    'paymentMethod', 'amount', 'location', 'signature', 'timestamp',
];
$data = [];
foreach ($fields as $field) {
    $data[$field] = requestValue($field);
}

if ($data['name'] === '' || $data['phone'] === '' || $data['signature'] === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please complete the required fields.']);
    exit;
}

$token = getenv('TELEGRAM_BOT_TOKEN') ?: '';
$chatId = getenv('TELEGRAM_CHAT_ID') ?: '';
$configPath = getenv('ELITE_ENCOUNTERS_CONFIG') ?: dirname(__DIR__, 2) . '/private-booking-config.php';
if (($token === '' || $chatId === '') && is_readable($configPath)) {
    $config = require $configPath;
    $token = $token ?: (string) ($config['TELEGRAM_BOT_TOKEN'] ?? '');
    $chatId = $chatId ?: (string) ($config['TELEGRAM_CHAT_ID'] ?? '');
}

if ($token === '' || $chatId === '') {
    error_log('Elite Encounters: Telegram configuration is missing.');
    http_response_code(503);
    echo json_encode(['success' => false, 'message' => 'Unable to submit your request right now.']);
    exit;
}

$escape = static fn(string $value): string => htmlspecialchars($value !== '' ? $value : '—', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$message = '<b>NEW BOOKING REQUEST</b>\n'
    . '<b>------------------------</b>\n'
    . '<b>Name:</b> ' . $escape($data['name']) . '\n'
    . '<b>Age:</b> ' . $escape($data['age']) . '\n'
    . '<b>Phone:</b> ' . $escape($data['phone']) . '\n'
    . '<b>Occupation:</b> ' . $escape($data['occupation']) . '\n'
    . '<b>Referral:</b> ' . $escape($data['referral']) . '\n'
    . '<b>ID Verified:</b> ' . $escape($data['idVerified']) . '\n'
    . '<b>Emergency Contact:</b> ' . $escape($data['emergencyContact']) . '\n'
    . '<b>Hygiene:</b> ' . $escape($data['hygiene']) . '\n'
    . '<b>Health Concerns:</b> ' . $escape($data['healthConcerns']) . '\n'
    . '<b>Unsafe Behavior:</b> ' . $escape($data['unsafeBehavior']) . '\n'
    . '<b>Under Influence:</b> ' . $escape($data['underInfluence']) . '\n'
    . '<b>Looking For:</b> ' . $escape($data['description']) . '\n'
    . '<b>Additional Notes:</b> ' . $escape($data['additionalNotes']) . '\n'
    . '<b>------------------------</b>\n'
    . '<b>Duration:</b> ' . $escape($data['duration']) . '\n'
    . '<b>Payment Method:</b> ' . $escape($data['paymentMethod']) . '\n'
    . '<b>Amount:</b> ' . $escape($data['amount']) . '\n'
    . '<b>Location:</b> ' . $escape($data['location']) . '\n'
    . '<b>Signature:</b> ' . $escape($data['signature']) . '\n'
    . '<b>Submitted:</b> ' . $escape($data['timestamp']);

$payload = http_build_query(['chat_id' => $chatId, 'text' => $message, 'parse_mode' => 'HTML']);
$endpoint = 'https://api.telegram.org/bot' . rawurlencode($token) . '/sendMessage';
$context = stream_context_create(['http' => [
    'method' => 'POST',
    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
    'content' => $payload,
    'timeout' => 15,
    'ignore_errors' => true,
]]);
$result = @file_get_contents($endpoint, false, $context);
$status = 0;
if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $match)) {
    $status = (int) $match[1];
}

if ($result === false || $status < 200 || $status >= 300) {
    error_log('Elite Encounters: Telegram delivery failed.');
    http_response_code(502);
    echo json_encode(['success' => false, 'message' => 'Unable to submit your request right now.']);
    exit;
}

echo json_encode(['success' => true]);
