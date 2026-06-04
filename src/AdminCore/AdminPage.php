<?php
session_start();

// Mensagem flash modal
if (isset($_SESSION['flash_message'])):
?>
    <div id="custom-alert" class="custom-alert">
        <div class="custom-alert-content <?= $_SESSION['flash_type'] ?>">
            <p><?= $_SESSION['flash_message'] ?></p>
            <button id="close-alert">OK</button>
        </div>
    </div>
<?php
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
endif;



// valida se é um admin e impede logs incomuns

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

$nome = $_SESSION['usuario_nome'];
$saldo = $_SESSION['usuario_saldo'];
$tipo = $_SESSION['usuario_tipo'];
$email = $_SESSION['usuario_email'];
$novaId = $_SESSION['usuario_novaid'];
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/NV-bank/public/styles/core.css">
    <title>Painel Nova Administrativo</title>
</head>

<body>
    <nav>
        <div class="sidebar">
            <h2 class="dash-title">dashboard</h2>
            <a class="core" href="./admboard.php">Core</a>
            <a href="./listUsuarios.php">Usuários</a>
            <a href="#">Relatórios</a>
            <a href="../logout.php">LOGOUT</a>

        </div>
    </nav>

    <main>
        <h1 class="logoCore">Admin Core</h1>
        <div class="box-usuarios">
            <div class="painel-usuarios">
                <h2>Usuários</h2>
                <h2 class="nusers">1.238</h2>
            </div>
            <div class="estastisticas">
                <img src="./assetsPrivate/grafico_estatisticas.webp" alt="Grafico de estatisticas">
            </div>
            <div class="grafico">
                <img src="./assetsPrivate/grafico_linhas.webp" alt="grafico de linhas">
            </div>
            <div class="grafico-Barras">
                <img src="./assetsPrivate/grafico_barras.webp" alt="grafico de barras">
            </div>

        </div>
    </main>

</body>

</html>