<?php
require 'config.php';

// Récupérer le message de l’utilisateur
$userMessage = $_POST['message'] ?? '';

// Préparer la réponse par défaut
$bot_reply = "Désolé, je ne peux pas répondre pour le moment.";

// Vérifier qu’on a un message
if (!empty($userMessage)) {
    // Préparer la requête pour OpenAI
    $ch = curl_init("https://api.openai.com/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: " . "Bearer " . OPENAI_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        "model" => OPENAI_MODEL,
        "messages" => [
            ["role" => "system", "content" => "Tu es un chatbot amical et utile."],
            ["role" => "user", "content" => $userMessage]
        ],
        "temperature" => OPENAI_SETTINGS['temperature'],
        "max_tokens" => OPENAI_SETTINGS['max_tokens']
    ]));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $bot_reply = "Erreur de connexion à l'API : " . curl_error($ch);
    } else {
        $data = json_decode($response, true);

        if (isset($data['error'])) {
            // Mode fallback si quota insuffisant ou autre erreur
            $error_type = $data['error']['code'] ?? 'unknown';
            if ($error_type === 'insufficient_quota') {
                // Réponse simulée
                $bot_reply = "🤖 (Mode simulation) Tu m’as dit : \"$userMessage\". Comme je n’ai pas de jetons OpenAI dispo, je fais semblant 😉.";
            } else {
                $bot_reply = "Erreur API : " . $data['error']['message'];
            }
        } else {
            $bot_reply = $data['choices'][0]['message']['content'];
        }
    }

    curl_close($ch);
}

// Retourner la réponse au front-end
echo json_encode(["reply" => $bot_reply]);
