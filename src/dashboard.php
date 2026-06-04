<?php
session_start();
require 'config.php';

// Capturar as variáveis da sessão em variáveis locais
$flash_message = $_SESSION['flash_message'] ?? null;
$flash_type = $_SESSION['flash_type'] ?? null;

$temNovaMensagem = false;
if ($flash_type === 'error' || $flash_type === 'info') {
    $temNovaMensagem = true;
}

// Limpar as variáveis da sessão para não mostrar novamente
unset($_SESSION['flash_message'], $_SESSION['flash_type']);

// Verificar login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.html");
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <link rel="stylesheet" href="../public/styles/dashboard.css">

    <!-- Verificando se há mesagens para mudar o icone -->
    <script>
        const temNovaMensagem = <?= $temNovaMensagem ? 'true' : 'false' ?>;
    </script>


</head>

<body>
    <!-- // Mensagem flash modal -->
    <?php if ($flash_message): ?>
        <div id="custom-alert" class="custom-alert">
            <div class="custom-alert-content <?= htmlspecialchars($flash_type) ?>">
                <p><?= htmlspecialchars($flash_message) ?></p>
                <button id="close-alert">OK</button>
            </div>
        </div>
    <?php endif; ?>

    <main>
        <div class="layout_mobile">
            <div class="header">
                <div class="main_header">
                    <!-- <img class="img_logo" src="../public/assets/logo.webp" alt="logo de perfil"> -->
                    <h1 class="title">NOVA-BANK</h1>
                    <span class="hour">12:56</span>
                </div>
                <div class="section">
                    <img class="icon_eye" src="./icons/eyes.png" alt="Mostrar/econder saldo" id="eyeBtn">
                    <img class="icon_notify" src="./icons/notifications.png" alt="icone de notificações">

                </div>
            </div>
            <div class="container_mobile">
                <div class="glass-card">
                    <div class="card-titulo">
                        <span id="saldoValue">Seu Saldo</span>
                        <img id="showSaldo" src="./icons/chip_card.png" alt="icone do cartão">
                    </div>
                    <div class="card-valor">
                        <span id="saldo-valor"><?= "R$ " . number_format($saldo, 2, ',', '.'); ?></span>
                        <p class="card_p">credit card</p>
                        <span class="card_number">*** *** *** 2789</span>
                    </div>
                </div>
                <div class="mains_transactions">
                    <div class="manager">
                        <div class="pix" data-bs-toggle="modal" data-bs-target="#modalPix">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                        <div class="extrato">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="more">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    </div>

                </div>
                <div class="transactins-menu">
                    <h3>VAI MOSTRAR ALGUMAS TRANSAÇÕES</h3>
                </div>
                <footer class="footer-bar">
                    <div class="scop">
                        <div class="footer-item">
                            <a class="writes" href="../src/logout.php">
                                <i class="bi bi-door-closed"></i>
                            </a>
                        </div>
                        <div class="footer-item">
                            <i class="bi bi-arrow-up"></i>
                        </div>
                        <div class="footer-item">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>

                </footer>
            </div>
            </footer>
        </div>
        </div>







        <!-- CHAT -->

        <div class="chat">
            <div class="imgChat">
                <img class="chatImg" src="./icons/chat.png" alt="Abrir Chat">
            </div>
            <div class="showChat">
                <div class="messages">
                    <p> <b>Moderador:</b> Olá! Como posso ajudar?</p>
                </div>
                <form class="chatForm">
                    <input type="text" placeholder="Digite sua mensagem" autocomplete="off" />
                    <button type="submit">Enviar</button>
                </form>
            </div>
        </div>
        </div>

        <!-- Navbar Compacta -->
        <div class="Navbar">
            <p class="writes" data-bs-toggle="modal" data-bs-target="#modalAccount">
                <i class="bi bi-person-circle"></i>
                <span class="nav-text">ACCOUNT</span>
            </p>
            <p class="writes" data-bs-toggle="modal" data-bs-target="#modalPix">
                <i class="bi bi-cash-stack"></i>
                <span class="nav-text">SEND MONEY</span>
            </p>
            <p class="writes" data-bs-toggle="modal" data-bs-target="#modalTransactions">
                <i class="bi bi-receipt"></i>
                <span class="nav-text">TRANSACTIONS</span>
            </p>
            <p> <a class="writes" href="../src/logout.php">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="nav-text">LOGOUT</span>
            </p>

            </a>
        </div>






        <!-- // descktop  -->
        <!-- Container Principal -->
        <div class="outBox">

            <!-- Parte do Perfil -->
            <div class="profile_box">
                <img class="img_profile" src="../public/assets/logo.webp" alt="foto perfil">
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
                        <form method="POST" action="./transfer.php">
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
                        $sql = "SELECT * FROM transactions WHERE remetente_id = :id ORDER BY id DESC LIMIT 10";
                        $stmt = $pdo->prepare($sql);
                        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                        $stmt->execute();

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
        // mudando estilo do chat se tiver mensagen

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof temNovaMensagem !== 'undefined' && temNovaMensagem) {
                const chatBtn = document.querySelector('.chatImg'); // o botão do chat com base no seu CSS
                if (chatBtn) {
                    chatBtn.classList.add('tem-mensagem');
                }
            }
        });


        document.addEventListener('DOMContentLoaded', () => {
            // Verifica se tem nova mensagem
            if (typeof temNovaMensagem !== 'undefined' && temNovaMensagem) {
                const chatBtn = document.querySelector('.chatImg');
                if (chatBtn) {
                    chatBtn.classList.add('tem-mensagem');
                } else {
                    console.warn('chatBtn não encontrado');
                }
            }

            // Alerta personalizado
            const alertBox = document.getElementById('custom-alert');
            const closeBtn = document.getElementById('close-alert');
            if (closeBtn && alertBox) {
                closeBtn.addEventListener('click', () => {
                    alertBox.style.animation = 'popOut 0.3s forwards';
                    setTimeout(() => alertBox.remove(), 300);
                });
            }

            const style = document.createElement('style');
            style.innerHTML = `
    @keyframes popOut {
      from { transform: scale(1); opacity: 1; }
      to { transform: scale(0.5); opacity: 0; }
    }
  `;
            document.head.appendChild(style);
        });


        // Fazendo função de econder saldo
        const eye = document.getElementById('eyeBtn'); // Agora pega o ícone do olho
        const saldo = document.getElementById('saldo-valor'); // Apenas o valor
        const originalValor = saldo.textContent;

        let isVisible = true;

        eye.addEventListener('click', () => {
            if (isVisible) {
                // Esconde o valor
                saldo.textContent = '*****';
                eye.src = './icons/closed_eyes.png';
            } else {
                // Volta o valor original
                saldo.textContent = originalValor;
                eye.src = './icons/eyes.png';
            }
            isVisible = !isVisible;
        });

        // CHAT

        const chatBtn = document.querySelector('.chatImg');
        const showChat = document.querySelector('.showChat');
        const chatForm = document.querySelector('.chatForm');
        const messagesDiv = document.querySelector('.messages');

        // ABRIR O CHAT
        chatBtn.addEventListener('click', async () => {
            showChat.classList.toggle('active');
            document.body.style.overflow = showChat.classList.contains('active') ? 'hidden' : '';

            if (chatBtn.classList.contains('tem-mensagem')) {
                chatBtn.classList.remove('tem-mensagem');
            }

            // CARREGAR AS MENSAGENS DO CHAT
            if (showChat.classList.contains('active')) {
                try {
                    const res = await fetch('carregar-mensagens.php');
                    const html = await res.text();
                    if (html.trim() === "" || html.trim() === null) {
                        messagesDiv.innerHTML = `
                <div class="no-message">
                    <p><i class="fa-regular fa-comment-dots"></i> Nenhuma mensagem no momento</p>
                </div>
            `;
                    } else {
                        messagesDiv.innerHTML = html;
                        messagesDiv.scrollTop = messagesDiv.scrollHeight;
                    }

                } catch (err) {
                    messagesDiv.innerHTML = `
            <div class="error-message">
                <p><i class="fa-solid fa-triangle-exclamation"></i> Erro ao carregar mensagens do sistema.</p>
            </div>
        `;
                }
            }

        });



        chatForm.addEventListener('submit', (e) => {
            e.preventDefault(); // evitar reload da página

            const input = chatForm.querySelector('input[type="text"]');
            const text = input.value.trim();

            if (text !== '') {
                const p = document.createElement('p');
                p.textContent = text;
                messagesDiv.appendChild(p);
                input.value = '';

                // Scrolla para o fim para mostrar a última mensagem
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }
        });
    </script>
</body>

</html>