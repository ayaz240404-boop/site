<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['text']) || !is_string($input['text'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No text provided']);
    exit;
}

$text = $input['text'];

$apiGatewayUrl = 'https://d5ddpi98s0s7d1g0os0n.y1haggxy.apigw.yandexcloud.net/translate';
$folderId = 'b1gd4nvtjlmdq0u1g3ts';

$postData = [
    'folderId' => $folderId,
    'texts' => [$text],
    'targetLanguageCode' => 'en',
];

$ch = curl_init($apiGatewayUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Api-Key ',
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    http_response_code(500);
    echo json_encode(['error' => 'Curl error: ' . curl_error($ch)]);
    curl_close($ch);
    exit;
}

curl_close($ch);

$data = json_decode($response, true);

if (!isset($data['translations'][0]['text'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Translation failed', 'response' => $response]);
    exit;
}

echo json_encode(['translation' => $data['translations'][0]['text']]);
