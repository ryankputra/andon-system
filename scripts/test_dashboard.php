<?php
// Skrip untuk menguji API call_endpoint
// Usage: php test_dashboard.php --lane=21 --category=electric --state=ON

$options = getopt('', ['lane:', 'category:', 'state:']);
$lane = $options['lane'] ?? null;
$category = $options['category'] ?? null;
$state = strtoupper($options['state'] ?? 'ON');

if (!$lane || !$category || !in_array($state, ['ON', 'OFF'])) {
    echo "Usage: php test_dashboard.php --lane=<line_number> --category=<electric|mechanic> --state=<ON|OFF>\n";
    exit(1);
}

$baseUrl = 'http://localhost/andon';
$endpoint = $baseUrl . '/index.php/andon/call_endpoint';

$data = [
    'lane' => $lane,
    'category' => $category,
    'state' => $state,
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $endpoint);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$error = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Removed curl_close() as it is deprecated in PHP 8.0+

if ($error) {
    echo "Error: $error\n";
    exit(2);
}

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";
