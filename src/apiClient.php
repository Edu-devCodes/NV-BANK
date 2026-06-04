<?php
require_once 'config.php';

function enviarParaApi(string $url, array $dados, string $token): ?string {
    $json = json_encode($dados);

    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ];



    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);

    $resposta = curl_exec($ch);

    if(curl_errno($ch)){
        $error_msg = curl_error($ch);
        curl_close($ch);
        throw new Exception("Erro no cURL: $error_msg");
    }

    curl_close($ch);
    return $resposta;
}
