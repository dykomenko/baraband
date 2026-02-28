<?php
/**
 * BARABAND — Form Handler
 * Sends form data to Telegram bot and optionally to email.
 *
 * SETUP:
 * 1. Create a Telegram bot via @BotFather and get the API token
 * 2. Get your chat ID (you can use @userinfobot in Telegram)
 * 3. Replace the values below
 */

// ===== CONFIGURATION =====
$telegram_token = 'YOUR_TELEGRAM_BOT_TOKEN';   // Replace with your bot token
$telegram_chat_id = 'YOUR_CHAT_ID';            // Replace with your Telegram chat ID

// Optional email notification
$email_to = 'kirill.dykomenko@gmail.com';
$email_enabled = false; // Set to true to enable email

// ===== CORS & Headers =====
header('Content-Type: application/json; charset=utf-8');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid method']);
    exit;
}

// ===== Sanitize Input =====
function clean($str) {
    return htmlspecialchars(trim($str ?? ''), ENT_QUOTES, 'UTF-8');
}

$name       = clean($_POST['name'] ?? '');
$phone      = clean($_POST['phone'] ?? '');
$event_date = clean($_POST['event_date'] ?? '');
$city       = clean($_POST['city'] ?? '');
$event_type = clean($_POST['event_type'] ?? '');
$program    = clean($_POST['program'] ?? '');
$message    = clean($_POST['message'] ?? '');

// ===== Validation =====
if (empty($name) || empty($phone)) {
    echo json_encode(['success' => false, 'error' => 'Name and phone are required']);
    exit;
}

// Basic anti-spam: honeypot field check
if (!empty($_POST['website'])) {
    // Bot detected
    echo json_encode(['success' => true]);
    exit;
}

// ===== Event type labels =====
$event_types = [
    'corporate' => 'Корпоративное мероприятие',
    'sport'     => 'Спортивное мероприятие',
    'city'      => 'Городской праздник',
    'festival'  => 'Фестиваль',
    'parade'    => 'Парад / Шествие',
    'wedding'   => 'Свадьба',
    'birthday'  => 'День рождения / Юбилей',
    'tv'        => 'ТВ-проект',
    'other'     => 'Другое',
];

$program_labels = [
    'obsession'   => 'Одержимость',
    'hippie'      => 'Хиппи',
    'amazons'     => 'Амазонки / БарабанщиЦЫ',
    'samba'       => 'Самба',
    'interactive' => 'Интерактив',
    'turnkey'     => 'Под ключ',
];

$event_label = $event_types[$event_type] ?? $event_type;
$program_label = $program_labels[$program] ?? ($program ?: 'Нужна консультация');

// ===== Build Telegram Message =====
$tg_message = "🥁 *Новая заявка с сайта БАРАБЭНД*\n\n";
$tg_message .= "👤 *Имя:* {$name}\n";
$tg_message .= "📞 *Телефон:* {$phone}\n";

if ($event_date) {
    $tg_message .= "📅 *Дата:* {$event_date}\n";
}
if ($city) {
    $tg_message .= "📍 *Город:* {$city}\n";
}
if ($event_label) {
    $tg_message .= "🎯 *Тип:* {$event_label}\n";
}
$tg_message .= "🎪 *Программа:* {$program_label}\n";

if ($message) {
    $tg_message .= "\n💬 *Комментарий:*\n{$message}\n";
}

$tg_message .= "\n⏰ " . date('d.m.Y H:i');

// ===== Send to Telegram =====
$success = true;

if ($telegram_token !== 'YOUR_TELEGRAM_BOT_TOKEN') {
    $tg_url = "https://api.telegram.org/bot{$telegram_token}/sendMessage";

    $tg_data = [
        'chat_id'    => $telegram_chat_id,
        'text'       => $tg_message,
        'parse_mode' => 'Markdown',
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $tg_url,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $tg_data,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        $success = false;
    }
}

// ===== Send Email (optional) =====
if ($email_enabled && $success) {
    $subject = "Заявка с сайта БАРАБЭНД: {$name}";

    $body = "Имя: {$name}\n";
    $body .= "Телефон: {$phone}\n";
    $body .= "Дата: {$event_date}\n";
    $body .= "Город: {$city}\n";
    $body .= "Тип мероприятия: {$event_label}\n";
    $body .= "Программа: {$program_label}\n";
    $body .= "Комментарий: {$message}\n";
    $body .= "\nДата заявки: " . date('d.m.Y H:i');

    $headers = "From: noreply@baraband.by\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

    mail($email_to, $subject, $body, $headers);
}

// ===== Log to file (backup) =====
$log_dir = __DIR__ . '/logs';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

$log_entry = date('Y-m-d H:i:s') . " | {$name} | {$phone} | {$city} | {$event_label} | {$program_label}\n";
file_put_contents($log_dir . '/leads.log', $log_entry, FILE_APPEND | LOCK_EX);

// ===== Response =====
echo json_encode(['success' => $success]);
