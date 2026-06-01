<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? '');

if (!$message) { echo json_encode(['reply' => 'Please ask me something.']); exit; }

$systemContext = "You are a helpful AI assistant for FoodFusion Pro, a premium food ordering restaurant. You help customers with menu recommendations, order queries, and food questions. Keep responses concise and friendly. Our menu includes burgers, pizzas, fried chicken, wraps, fries, and drinks. Prices range from PKR 180 to PKR 1200. Delivery fee is PKR 99. We operate daily 10AM-11PM.";

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . GEMINI_API_KEY;
$payload = json_encode([
    'contents' => [
        ['role' => 'user', 'parts' => [['text' => $systemContext . "\n\nUser: " . $message]]]
    ],
    'generationConfig' => ['maxOutputTokens' => 200, 'temperature' => 0.7]
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json']
]);
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) { echo json_encode(['reply' => 'Sorry, AI service is unavailable right now. Please contact us directly.']); exit; }

$data = json_decode($response, true);
$reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Sorry, I could not generate a response. Please try again.';

echo json_encode(['reply' => $reply]);
