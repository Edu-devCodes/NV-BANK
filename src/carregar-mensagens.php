<?php
session_start();
require 'config.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401); // Não autorizado
    echo json_encode(['erro' => 'Usuário não autenticado']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];


$stmt = $pdo->prepare("SELECT conteudo, criado_em FROM mensagens WHERE usuario_id = ? AND lido = 0 ORDER BY criado_em DESC LIMIT 20");

$stmt->execute([$usuario_id]);
$mensagens = $stmt->fetchAll();



// MARCAR COMO LIDO
$pdo->prepare("UPDATE mensagens SET lido = 1 WHERE usuario_id = ? ")->execute([$usuario_id]);

// Retorna como HTML já montado:
if (count($mensagens) === 0) {
    echo ''; // Caso vazio mostro na tela que não há mensagens no momento
} else {
    foreach ($mensagens as $msg) {
        // Aqui você pode adaptar para diferenciar msg do sistema ou usuário se desejar
        // Exemplo com tudo sendo msg do sistema por enquanto
        echo '<div class="msg-sistema">';
        echo '<p>' . htmlspecialchars($msg['conteudo']) . '</p>';
        echo '<span class="data">' . date('d/m/Y H:i', strtotime($msg['criado_em'])) . '</span>';
        echo '</div>';
    }
}

// algum tipo de logica para apagar a mensagem dps de certo tempo do banco de dados ou mostrar apenas as que não foram lidas
?>