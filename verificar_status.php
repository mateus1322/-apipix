<?php
header('Content-Type: application/json');

$hash = $_GET['hash'] ?? null;
if (!$hash) {
    echo json_encode(["error" => "Faltando hash"]);
    exit;
}

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.paradisepag.com/v1/charges/$hash",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer 5dn50nlwYcYLBB302qdExQ9rBCOOAhyb4P2bgiwq3kMkwovMmuPIZ0aqjlFe"
    ]
]);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    exit;
}
curl_close($ch);

$data = json_decode($response, true);

echo json_encode([
    "payment_status" => $data['status'] ?? 'pending'
]);
