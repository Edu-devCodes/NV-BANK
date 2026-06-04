<?php
use Firebase\JWT\JWT;

require_once 'config.php';

function gerarTokenJWT(): string {
    $payload = [
        'app' => 'nv-bank',
        'iat' => time(),
        'exp' => time() + 300,
    ];

    return JWT::encode($payload, JWT_SECRET, 'HS256');
}
