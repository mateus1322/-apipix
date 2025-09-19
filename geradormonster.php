<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$name  = $input['name'] ?? 'Cliente Teste';
$email = $input['email'] ?? 'teste@exemplo.com';
$cpf   = $input['cpf'] ?? '';
$phone = $input['phone'] ?? '';
$amount = $input['amount'] ?? 4000; // em centavos (R$ 40,00)

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.paradisepag.com/v1/charges",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer 5dn50nlwYcYLBB302qdExQ9rBCOOAhyb4P2bgiwq3kMkwovMmuPIZ0aqjlFe"
    ],
    CURLOPT_POSTFIELDS => json_encode([
        "amount" => $amount,
        "currency" => "BRL",
        "payment_method" => "pix",
        "customer" => [
            "name" => $name,
            "email" => $email,
            "cpf" => $cpf,
            "phone" => $phone
        ]
    ])
]);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo json_encode(["success" => false, "error" => curl_error($ch)]);
    exit;
}
curl_close($ch);

$data = json_decode($response, true);

if (isset($data['id'])) {
    echo json_encode([
        "success" => true,
        "transaction_hash" => $data['id'],
        "pix_data" => [
            "qrCodeText" => $data['pix']['qr_code'] ?? '',
            "qrCodeImage" => $data['pix']['qr_code_base64'] ?? ''
        ]
    ]);
} else {
    echo json_encode(["success" => false, "error" => $data]);
}
