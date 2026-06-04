<?php
session_start();
require '../config.php';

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

// Verificar login e se é admin
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

$id = $_SESSION['usuario_id'];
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
    <title>Dashboard Nova Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/NV-bank/public/styles/amboard.css">
</head>

<body>
    <div id="bolinha"></div>
    <nav>
        <div class="sidebar">
            <h2 class="dash-title">dashboard</h2>
            <a class="core" href="./AdminPage.php">Admin</a>
            <a href="./listUsuarios.php">Usuários</a>
            <a href="#">Relatórios</a>
            <a href="#">Configurações</a>

        </div>
    </nav>
    <main>


        <!-- Navbar Compacta -->
        <div class="Navbar">
            <p class="writes" data-bs-toggle="modal" data-bs-target="#modalAccount">ACCOUNT</p>
            <p class="writes" data-bs-toggle="modal" data-bs-target="#modalPix">SEND MONEY</p>
            <p class="writes" data-bs-toggle="modal" data-bs-target="#modalTransactions">TRANSACTIONS</p>
            <a class="writes" href="../logout.php">LOGOUT</a>
        </div>

        <!-- Container Principal -->
        <div class="outBox">

            <!-- Parte do Perfil -->
            <div class="profile_box">
                <img class="img_profile" src="/NV-bank/public/assets/logo.webp" alt="foto perfil">
                <p class="pname"><?php echo $nome; ?></p>
            </div>

            <!-- Saldo -->
            <div class="saldo">
                <h3>SALDO</h3>
                <span><?php echo "R$ " . number_format($saldo, 2, ',', '.'); ?></span>
            </div>

        </div>

        <!-- Modal Account -->
        <div class="modal fade" id="modalAccount" tabindex="-1" aria-labelledby="modalAccountLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content bg-dark text-light">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalAccountLabel">ACCOUNT</h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Bem-vindo(a) <?php echo $nome; ?>,<br>
                            ao Nova-Bank, o banco do futuro.</p>
                        <hr>
                        <p>Nome: <?php echo $nome ?></p>
                        <p>E-mail: <?php echo $email ?></p>
                        <p>Tipo de Conta: <?php echo $tipo; ?></p>
                        <p>Saldo Atual: <?php echo "R$ " . number_format($saldo, 2, ',', '.'); ?></p>
                        <p>Nova Id: <?php echo $novaId; ?></p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal PIX -->
        <div class="modal fade" id="modalPix" tabindex="-1" aria-labelledby="modalPixLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content bg-dark text-light">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalPixLabel">SEND MONEY (PIX)</h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="../transfer.php">
                            <div class="mb-3">
                                <label class="form-label">Destinatário</label>
                                <input type="text" class="form-control" placeholder="NOVA-ID" name="destinatario" required maxlength="4">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Valor</label>
                                <input type="number" class="form-control" placeholder="R$" name="valor" required min="0.01" step="0.01">
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                        <button type="submit" class="btn btn-success">Transferir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Transactions -->
        <div class="modal fade" id="modalTransactions" tabindex="-1" aria-labelledby="modalTransactionsLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content bg-dark text-light">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalTransactionsLabel">TRANSACTIONS</h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?php
                        $sql = "SELECT * FROM transactions WHERE remetente_id = $id ORDER BY id DESC LIMIT 10";
                        $stmt = $pdo->query($sql);

                        if ($stmt === false) {
                            $erro = $pdo->errorInfo();
                            echo "Erro ao executar a consulta: " . $erro[2];
                            exit;
                        }

                        echo "<p>Últimas transações:</p>";
                        echo "<ul class='lista-transacoes'>";
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<li>";
                            echo "Destinatário: {$row['destinatario_id']} <br>";
                            echo "Valor: R$ " . number_format($row['valor'], 2, ',', '.') . "<br>";
                            echo "Data: " . date('d/m/Y', strtotime($row['data'])) . "<br>";
                            echo "</li>";
                        }
                        echo "</ul>";
                        ?>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- JS do Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!--  mechendo com algumas mensagens -->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertBox = document.getElementById('custom-alert');
            const closeBtn = document.getElementById('close-alert');

            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    alertBox.style.animation = 'popOut 0.3s forwards';
                    setTimeout(() => alertBox.remove(), 300);
                });
            }

            // Animação de saída
            const style = document.createElement('style');
            style.innerHTML = `
      @keyframes popOut {
        from { transform: scale(1); opacity: 1; }
        to { transform: scale(0.5); opacity: 0; }
      }
    `;
            document.head.appendChild(style);
        });

        // Animando a bolinha

        const bolinha = document.getElementById('bolinha')
        let pos = {
            x: window.innerWidth / 2,
            y: window.innerHeight / 2
        };
        let target = {
            x: pos.x,
            y: pos.y
        };

        document.addEventListener('click', (e) => {
            target.x = e.clientX;
            target.y = e.clientY;
        });

        function animar() {
            pos.x += (target.x - pos.x) * 0.1;
            pos.y += (target.y - pos.y) * 0.1;


            bolinha.style.left = `${pos.x}px`;
            bolinha.style.top = `${pos.y}px`;

            requestAnimationFrame(animar);
        }

        animar();
    </script>


</body>

</html>