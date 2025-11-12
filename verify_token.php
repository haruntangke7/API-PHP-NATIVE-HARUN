<?php
$secret = '123456789harun123456789876543212';

function base64UrlDecode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) $data .= str_repeat('=', 4 - $remainder);
    return base64_decode(strtr($data, '-_', '+/'));
}

// Ambil token dari header Authorization
$headers = getallheaders();
if (!isset($headers['Authorization'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Authorization header missing']);
    exit;
}

$authHeader = $headers['Authorization'];
list($type, $jwt) = explode(' ', $authHeader);

if ($type !== 'Bearer') {
    http_response_code(400);
    echo json_encode(['error' => 'Bearer token required']);
    exit;
}

// Pecah token
list($header64, $payload64, $signature) = explode('.', $jwt);

// Verifikasi signature
$expectedSig = rtrim(strtr(base64_encode(hash_hmac('sha256', "$header64.$payload64", $secret, true)), '+/', '-_'), '=');
if(!hash_equals($expectedSig, $signature)) {
    http_response_code(401);
    echo json_encode(['status'=>'invalid','message'=>'Signature tidak cocok']);
    exit;
}

// Decode payload
$payload = json_decode(base64UrlDecode($payload64), true);

// Cek expired
if(isset($payload['exp']) && $payload['exp'] < time()) {
    http_response_code(401);
    echo json_encode(['status'=>'expired','message'=>'Token sudah tidak aktif','payload'=>$payload]);
    exit;
}

// Token valid
echo json_encode(['status'=>'active','message'=>'Token masih aktif','payload'=>$payload]);
