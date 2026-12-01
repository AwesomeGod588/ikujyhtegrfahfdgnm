<?php
error_reporting(0);

// ── Capture IP (handle proxies) ──
if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
} else {
    $ip = $_SERVER['REMOTE_ADDR'];
}

// ── Geo lookup ──
$url = "http://ip-api.com/json/" . $ip . "?fields=status,country,regionName,city,isp,query";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$resp = curl_exec($ch);
curl_close($ch);

$details     = json_decode($resp, true);
$countryname = $details['country']    ?? 'Unknown';
$city        = $details['city']       ?? 'Unknown';
$isp         = $details['isp']        ?? 'Unknown';
$region      = $details['regionName'] ?? 'Unknown';
$hostname    = @gethostbyaddr($ip) ?: 'Unknown';
$useragent   = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

// ── Build message ──
$message  = "🟣 New Bot - AP'S 🟣\n\n";
$message .= "🌐 IP: $ip\n";
$message .= "🏳️ Country: $countryname\n";
$message .= "📍 Region: $region\n";
$message .= "🏙️ City: $city\n";
$message .= "📡 ISP: $isp\n";
$message .= "🖥️ Hostname: $hostname\n";
$message .= "🧠 User-Agent: $useragent\n";
$message .= "⏰ Time: " . date('Y-m-d H:i:s') . "\n";

// ── Send to Telegram ──
$settings = include 'settings.php';
if ($settings['telegram'] == "1") {
    $send = [
        'chat_id' => $settings['chat_id'],
        'text'    => $message
    ];
    $website = "https://api.telegram.org/{$settings['bot_url']}";
    $ch = curl_init($website . '/sendMessage');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($send));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_exec($ch);
    curl_close($ch);
}

// ── Redirect to invite ──
header("Location: loading.html");
exit;
?>