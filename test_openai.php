<?php
require 'config.php';

$userMessage = "Bonjour, je teste ma nouvelle clé OpenAI";

$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . OPENAI_API_KEY
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "model" => OPENAI_MODEL,
    "messages" => [
        ["role" => "system", "content" => "Tu es un chatbot utile."],
        ["role" => "user", "content" => $userMessage]
    ],
    "temperature" => OPENAI_SETTINGS['temperature'],
    "max_tokens" => OPENAI_SETTINGS['max_tokens']
]));

$response = curl_exec($ch);
if(curl_errno($ch)){
    echo 'Erreur cURL : ' . curl_error($ch);
} else {
    $data = json_decode($response, true);
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}
curl_close($ch);
