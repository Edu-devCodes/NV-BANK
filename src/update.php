<?php
require_once '../src/config.php';
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: ../public/login.html");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario_Id = $_POST['usuario_id'];
    $updNome = $_POST['nome'];
    $updEmail = $_POST['email'];
    $updTipo = $_POST['tipo'];
    $updSaldo = $_POST['saldo'];
}

// var_dump($_POST);
// exit();

// valida formato do email
if (!filter_var($updEmail, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../src/AdminCore/listUsuarios.php?status=erro_email_invalido");
    exit();
}

//  Validação de campos vazios
if (empty($updNome) || empty($updEmail) || empty($updTipo) || $updSaldo === '') {
    header("Location: ../src/AdminCore/listUsuarios.php?status=campos_vazios");
    exit();
}


$stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, tipo_usuario = ?, saldo = ? WHERE id = ?");

$stmt->execute([$updNome, $updEmail, $updTipo, $updSaldo, $usuario_Id]);

    header("Location: ../src/AdminCore/listUsuarios.php?status=sucesso");
    exit();

