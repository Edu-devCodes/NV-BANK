<?php
require_once 'jwtHelper.php';
require_once 'apiClient.php';

$dadosTransferencia = [
    [
        "valor" => 5000,
        "hora" => date("H:i"),
        "frequencia" => 2,
        "ip_Suspeito" => true,
        "dispositivo_incomum" => false
    ]
];

$token = gerarTokenJWT();

try {
    $resposta = enviarParaApi(API_TRANSFER_URL, $dadosTransferencia, $token);
    echo "Resposta análise transferência: $resposta";
} catch (Exception $e) {
    echo "Erro ao enviar análise: " . $e->getMessage();
}
