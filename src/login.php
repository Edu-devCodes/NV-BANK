<?php
require 'config.php';
require_once 'jwtHelper.php';
require_once 'apiClient.php';
session_start(); // Importante: sempre no topo para usar $_SESSION

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['passwd'] ?? '';

    $ipAtual = $_SERVER["REMOTE_ADDR"];
    date_default_timezone_set('America/Sao_Paulo'); // ou o timezone da sua região
    $hora = date("G"); // hora atual (0 a 23)

    // Inicializa tentativas e ipAnterior se não existirem
    $_SESSION["tentativas"] = $_SESSION["tentativas"] ?? 0;
    $_SESSION["ipAnterior"] = $_SESSION["ipAnterior"] ?? $ipAtual;

    // Validações básicas
    if (empty($email) || empty($senha)) {
        header("Location: ../public/login.html?status=erro_campos_vazios");
        exit();
    }

    if (strlen($senha) < 6) {
        header("Location: ../public/login.html?status=erro_senha_minima");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../public/login.html?status=erro_email_invalido");
        exit();
    }

    // Busca usuário no banco
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        $senha_do_banco = $usuario['senha'];

        // Verifica se o usuário está bloqueado
        if ($usuario['bloqueado']) {
            if ($usuario['tipo_bloqueio'] === 'temporario') {
                $agora = new DateTime();
                $desbloqueio = new DateTime($usuario['desbloqueio_em']);

                if ($agora < $desbloqueio) {
                    header("Location: ../public/login.html?status=conta_temporariamente_bloqueada");
                    exit();
                } else {
                    // Tempo expirou → desbloqueia
                    $stmt = $pdo->prepare("UPDATE usuarios SET bloqueado = 0, tipo_bloqueio = NULL, motivo_bloqueio = NULL, desbloqueio_em = NULL WHERE id = ?");
                    $stmt->execute([$usuario['id']]);
                }
            } else {
                // Bloqueio definitivo
                header("Location: ../public/login.html?status=conta_bloqueada_definitivamente");
                exit();
            }
        }

        // Verifica senha
        if (password_verify($senha, $senha_do_banco)) {
            // Login OK: reseta tentativas e salva dados na sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_saldo'] = $usuario['saldo'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_tipo'] = $usuario['tipo_usuario'];
            $_SESSION['usuario_novaid'] = $usuario['nova_id'];

            $_SESSION['tentativas'] = 0; // zera tentativas
            $_SESSION['ipAnterior'] = $ipAtual;

            if ($usuario['tipo_usuario'] == 'admin') {
                header("Location: ./AdminCore/admboard.php");
            } else {
                header("Location: ../src/dashboard.php");
            }
            exit();
        } else {
            // Senha incorreta: incrementa tentativas e atualiza ipAnterior
            $ipRepetido = ($_SESSION['ipAnterior'] === $ipAtual) ? 0 : 2;
            $_SESSION['tentativas']++;
            $_SESSION['ipAnterior'] = $ipAtual;

            if ($_SESSION['tentativas'] >= 3 || $ipRepetido === 2) {
                $token = gerarTokenJWT();

                $dadosia = [[
                    "tentativas" => $_SESSION['tentativas'],
                    "hora" => intval($hora),
                    "ipRepetido" => $ipRepetido
                ]];

                $jsonDados = json_encode($dadosia);

                $url = API_LOGIN_URL; // se quiser usar a constante do .env
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token
                ]);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDados);

                $resposta = curl_exec($ch);
                curl_close($ch);



                $resultadoIA = json_decode($resposta, true);

                if ($resultadoIA && isset($resultadoIA[0])) {
                    $risco = floatval($resultadoIA[0]);

                    if ($risco >= 0.9) {
                        // Bloqueio definitivo
                        $stmt = $pdo->prepare("UPDATE usuarios SET bloqueado = 1, tipo_bloqueio = 'definitivo', motivo_bloqueio = 'Risco alto detectado pela IA' WHERE email = ?");
                        $stmt->execute([$email]);
                    } elseif ($risco >= 0.6) {
                        // Bloqueio temporário 10 minutos
                        $desbloqueio = (new DateTime())->modify('+10 minutes')->format('Y-m-d H:i:s');
                        $stmt = $pdo->prepare("UPDATE usuarios SET bloqueado = 1, tipo_bloqueio = 'temporario', motivo_bloqueio = 'Risco médio detectado pela IA', desbloqueio_em = ? WHERE email = ?");
                        $stmt->execute([$desbloqueio, $email]);
                    }
                }
            }

            header("Location: ../public/login.html?status=senha_incorreta");
            exit();
        }
    } else {
        // Email não cadastrado
        header("Location: ../public/login.html?status=email_ncadastrado");
        exit();
    }
}
