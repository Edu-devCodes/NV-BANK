<?php
require_once 'jwtHelper.php';
require_once 'apiClient.php';

session_start();

$dadosLogin = [[
    "tentativas" => $_SESSION['tentativas'] ?? 0,
    "hora" => intval(date("G")),
    "ipRepetido" => $ipRepetido
]];


$token = gerarTokenJWT();

try {
    $resposta = enviarParaApi(API_LOGIN_URL, $dadosLogin, $token);
    echo "Resposta análise login: $resposta";
} catch (Exception $e) {
    echo "Erro ao enviar análise: " . $e->getMessage();
}
