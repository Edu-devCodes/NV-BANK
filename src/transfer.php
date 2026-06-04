<?php
session_start();
require_once 'jwtHelper.php';
require_once 'apiClient.php';
require 'config.php';

// Função para redirecionamento baseado no tipo de usuário
function redirecionarUsuario()
{
      session_write_close(); // força salvar sessão antes do redirecionamento

    if ($_SESSION['usuario_tipo'] != 'admin') {
        header('Location: dashboard.php');
    } else {
        header('Location: /NV-bank/src/AdminCore/admboard.php');
    }
    exit;
}

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['flash_message'] = "Você precisa estar logado para realizar uma transferência.";
    $_SESSION['flash_type'] = "error";
    header('Location: dashboard.php');
    exit;
}

// Processamento do POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_tipo = $_SESSION['usuario_tipo']; // Consistência aqui
    $remetente_id = $_SESSION['usuario_id']; // id do usuario aq
    $destinatario_novaid = trim($_POST['destinatario']);
    $valor = floatval($_POST['valor']);

    date_default_timezone_set('America/Sao_Paulo');  // definindo a hora padrão
    $horatransação =  date("G"); // hora atual (0 a 23)

    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_do_usuario = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip_do_usuario = $_SERVER['REMOTE_ADDR'];
    }

    if ($valor <= 0) {
        $_SESSION['flash_message'] = "Valor inválido para transferência.";
        $_SESSION['flash_type'] = "error";
        redirecionarUsuario();
    }

    // Buscar destinatário
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nova_id = ?");
    $stmt->execute([$destinatario_novaid]);

    if ($stmt->rowCount() == 0) {
        $_SESSION['flash_message'] = "Destinatário não encontrado.";
        $_SESSION['flash_type'] = "error";
        redirecionarUsuario();
    }

    $destinatario = $stmt->fetch();
    $destinatario_id = $destinatario['id'];

    if ($remetente_id == $destinatario_id) {
        $_SESSION['flash_message'] = "Não é possível transferir para você mesmo.";
        $_SESSION['flash_type'] = "error";
        redirecionarUsuario();
    }

    // Verificar saldo
    $stmt = $pdo->prepare("SELECT saldo FROM usuarios WHERE id = ?");
    $stmt->execute([$remetente_id]);
    $remetente = $stmt->fetch();

    if ($remetente['saldo'] < $valor) {
        $_SESSION['flash_message'] = "Saldo insuficiente para a transferência.";
        $_SESSION['flash_type'] = "error";
        redirecionarUsuario();
    }

    // quando passar por todasa as verificações comuns
    // se comunicar a api dps de todas as verificações para ver se a trasação é fraudulenta
    // 1-verificando o ip do usuario
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario_ips WHERE usuario_id = ? AND ip = ?");
    $stmt->execute([$remetente_id, $ip_do_usuario]);
    $ip_comum = $stmt->fetchColumn() > 0 ? 1 : 0;

    // 2- Verificar o número de transações das utimas horas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE remetente_id = ? AND data >= NOW() - INTERVAL 1 HOUR");
    $stmt->execute([$remetente_id]);
    $frequencia = $stmt->fetchColumn();

    // 3- Verificando o user agent do usuario
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario_dispositivos WHERE usuario_id = ? AND user_agent = ?");
    $stmt->execute([$remetente_id, $user_agent]);
    $dispositivo_incomum = $stmt->fetchColumn() > 0 ? 0 : 1;


$dadosTransferencia = [
    [
        "valor" =>  $valor,
        "hora" => $horatransação,
        "frequencia" => $frequencia,
        "ip_Suspeito" => $ip_comum,
        "dispositivo_incomum" => $dispositivo_incomum
    ]
];

// Gera token JWT
$token = gerarTokenJWT();

// Envia dados para a API antifraude
try {
    $resposta = enviarParaApi(API_TRANSFER_URL, $dadosTransferencia, $token);

    // Se for uma string, pode ser um erro JSON como '{"erro": "..."}'
    if (is_string($resposta)) {
        $respostaJson = json_decode($resposta, true);

        // Se for um erro da API, trata como inválido
        if (isset($respostaJson['erro'])) {
            $resposta = false;
        }

        // Se for string mas não contém erro, mantém como está (não sobrescreve $resposta)
    }

    // Se já for array e contém erro
    elseif (is_array($resposta) && isset($resposta['erro'])) {
        $resposta = false;
    }

    // Qualquer outro tipo inesperado
    elseif (!is_array($resposta)) {
        $resposta = false;
    }

} catch (Exception $e) {
    $resposta = false;
}




//  var_dump($resposta);
//  die();

    // verificando se a conexão deu certo 
    if ($resposta === false || empty($resposta)) {
    $_SESSION['flash_message'] = "Erro de análise. Transação cancelada por segurança.";
    $_SESSION['flash_type'] = "error";

    $mnsg = "Sua transação foi cancelada devido a um tempo de resposta excedido ou à identificação de atividade incomum. Recomendamos tentar novamente mais tarde.";
    $tipo = "Falha devido comunicação com a IA antifraude";

    $stmt = $pdo->prepare("INSERT INTO mensagens (usuario_id, conteudo, tipo, lido, criado_em) VALUES 
    (?,?,?,0,NOW())");

    $stmt->execute([$remetente_id, $mnsg, $tipo]);

    // já que com certeza tem mensagens novas aqui memso eu posso fazer algum tipo de logica para mudar a cor
    redirecionarUsuario();
}

    // Decodificar resposta
    $resultadoIA = json_decode($resposta, true);

    $chanceFraude = $resultadoIA[0]; // resultado da IA


    if ($chanceFraude >= 0.8) {
        // Bloqueia a transação
        $_SESSION['flash_message'] = "Transação suspeita bloqueada ❌";
        $_SESSION['flash_type'] = "info";

        $mnsg = "Esta transação foi bloqueada devido a detecção de padrões suspeitos em nossa análise de segurança. Suporte disponível para assistência.";
        $tipo = "Transação com alto risco de fraude";

        $stmt = $pdo->prepare("INSERT INTO mensagens (usuario_id, conteudo, tipo, lido, criado_em) VALUES 
        (?,?,?,0,NOW())");

        $stmt->execute([$remetente_id, $mnsg, $tipo]);
            redirecionarUsuario();
        } else {
        // Permite a transação
        $pdo->beginTransaction();

    try {
        // Subtrair do remetente
        $stmt = $pdo->prepare("UPDATE usuarios SET saldo = saldo - ? WHERE id = ?");
        $stmt->execute([$valor, $remetente_id]);

        // Adicionar ao destinatário
        $stmt = $pdo->prepare("UPDATE usuarios SET saldo = saldo + ? WHERE id = ?");
        $stmt->execute([$valor, $destinatario_id]);

        // Registrar transação
        $stmt = $pdo->prepare(
            "INSERT INTO transactions (remetente_id, destinatario_id, valor, data) 
            VALUES (?, ?, ?, NOW())"
        );
        $stmt->execute([$remetente_id, $destinatario_id, $valor]);

        $pdo->commit();

        // Atualizar saldo na sessão
        $_SESSION['usuario_saldo'] -= $valor;

        $_SESSION['flash_message'] = "Transferência concluída com sucesso!";
        $_SESSION['flash_type'] = "success";

        redirecionarUsuario();
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['flash_message'] = "Erro ao processar transferência.";
        $_SESSION['flash_type'] = "error";
        redirecionarUsuario();
    }
}
}