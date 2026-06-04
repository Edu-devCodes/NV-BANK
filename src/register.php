<?php
require 'config.php';

// gerando o nova-id
function gerarNovaid($pdo)
{
    do {
        $nova_id = str_pad(rand(0, 9999), 4, 'O', STR_PAD_LEFT);
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nova_id = ?");
        $stmt->execute([$nova_id]);
    } while ($stmt->rowCount() > 0);
    return $nova_id;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['usuario'];
    $email = $_POST['email'];
    $senha = $_POST['passwd'];
    $confsenha = $_POST['confirmpasswd'];
    $tipo_usuario = 'comum';
    $saldo = 0.00;
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    // pegando o ip do usuario
    function getUserIP()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        }

        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // Pode ter vários IPs, pega o primeiro
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        }

        return $_SERVER['REMOTE_ADDR'];
    }

    $ip = getUserIP(); // ip do usuario
    if ($ip === "::1") {
    $ip = "127.0.0.1"; // opcional
}


    //  Validação de campos vazios
    if (empty($nome) || empty($email) || empty($senha) || empty($confsenha)) {
        header("Location: ../public/cadastro.html?status=erro_campos_vazios");
        exit();
    }

    // define numero minimo de caracteres na senha (extemamente importante)
    if (strlen($senha) < 6) {
        header("Location: ../public/cadastro.html?status=erro_senha_minima");
        exit();
    }


    // verifica se as senhas são iguais
    if ($senha !== $confsenha) {
        header("Location: ../public/cadastro.html?status=erro_senhas");
        exit();
    }

    // valida formato do email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../public/cadastro.html?status=erro_email_invalido");
        exit();
    }

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        header("Location: ../public/cadastro.html?status=erro_email");
        exit;
    } else {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        // GERANDO NOVA ID
        $nova_id = gerarNovaid($pdo);

        // 1-Inserindo os dados no banco de dados padrão
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo_usuario, saldo, nova_id) VALUES (?, ?, ?, ?, ?,?)");
        if ($stmt->execute([$nome, $email, $senha_hash, $tipo_usuario, $saldo, $nova_id])) {

            $usuario_id = $pdo->lastInsertId();

            // 2-Inserindo ip do úsuario no banco de dados, tabela de ips
            $stmt = $pdo ->prepare("INSERT INTO usuario_ips (usuario_id, ip, data_ultimo_uso) VALUES
            (?,?, NOW())");
            $stmt->execute([$usuario_id, $ip]);

            // 3- Inserindo informações do dispositivo na tabela respectiva
            $stmt = $pdo->prepare("INSERT INTO usuario_dispositivos (usuario_id, user_agent, registrado_em) VALUES (?,?, NOW())"); // O NOW gera a data atual no proprio sql
            $stmt->execute([$usuario_id, $user_agent]);


            header("Location: ../public/login.html?status=sucesso");
            exit;
        } else {
            header("Location: ../public/login.html?status=erro_cadastro");
            exit;
        }
    }
}
