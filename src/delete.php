<?php
require_once '../src/config.php';
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: ../public/login.html");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $id = $_GET['id'];
}

// 2. Verifica se o ID foi passado pela URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
       header('Location: ../src/AdminCore/listUsuarios.php?status=invalid_id');
    exit;
}

$id = intval($_GET['id']); // Sanitize

// 3. Evita que o admin delete a própria conta (opcional, mas recomendado)
if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $id) {
    header('Location: ../src/AdminCore/listUsuarios.php?status=our_cont_deleted');
    exit;
}

// 4. Verifica se o usuário existe antes de deletar (opcional, mas seguro)
$stmtCheck = $pdo->prepare("SELECT id FROM usuarios WHERE id = ?");
$stmtCheck->execute([$id]);

if ($stmtCheck->rowCount() === 0) {
       header('Location: ../src/AdminCore/listUsuarios.php?status=inexistent_account');
    exit;
} else {

    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: ../src/AdminCore/listUsuarios.php?status=sucess_deleted');
    exit;
}
