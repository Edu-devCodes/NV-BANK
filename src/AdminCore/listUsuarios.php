<?php
require_once '../config.php';
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: ../dashboard.php");
    exit();
}


$stmt = $pdo->query("SELECT id,nome,email,tipo_usuario,saldo FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);



$searchTerm = $_GET['search'] ?? '';

if ($searchTerm) {
    $stmt = $pdo->prepare("SELECT id, nome, email, tipo_usuario, saldo FROM usuarios WHERE nome LIKE ?");
    $stmt->execute(["%$searchTerm%"]);
} else {
    $stmt = $pdo->query("SELECT id, nome, email, tipo_usuario, saldo FROM usuarios");
}

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/NV-bank/public/styles/usuarios.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>TABELA DE USUÁRIOS</title>
</head>

<body>
    <header>
        <nav>
            <div class="sidebar">
                <h2 class="dash-title">dashboard</h2>
                <a class="core" href="./admboard.php">Core</a>
                <a href="./AdminPage.php">Admin</a>
                <a href="#">Relatórios</a>
                <a href="../logout.php">LOGOUT</a>

            </div>
        </nav>
    </header>
    <section class="search">
        <form method="get" action="">
            <div class="search-container">
                <input type="text" name="search" placeholder="Pesquisar usuário..." value="<?= htmlspecialchars($searchTerm) ?>">
                <button type="submit" class="btnSearch"><img src="./assetsPrivate/magnifying-glass.png" alt="logo da lupa de pesquisa"></button>
        </form>
    </section>
    <main>
        </div>
        <div class="content">
            <div class="title2">
                <!-- apenas para dar um espaçamento memso ksksk -->
            </div>
        </div>

        <div class="table-Container">
            <table>
                <thead>
                    <tr>
                        <th>ID </th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Status</th>
                        <th>Saldo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $index => $usuario): ?>
                        <?php
                        // Usuários com índice par são online, ímpar offline
                        $status = ($index % 2 === 0) ? 'online' : 'offline';
                        ?>
                        <tr>
                            <td> <?= $usuario['id'] ?> </td>
                            <td><?= htmlspecialchars($usuario['nome']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td><?= $usuario['tipo_usuario'] ?></td>
                            <td>
                                <?php if ($status === 'online'): ?>
                                    <span class="online">online</span>
                                <?php else: ?>
                                    <span class="offline">offline</span>
                                <?php endif; ?>
                            </td>
                            <td>R$<?= number_format($usuario['saldo'], 2, '.', ',') ?></td>
                            <td>
                                <button
                                    class="btnEdit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editarUsuarioModal"
                                    data-id="<?= $usuario['id'] ?>"
                                    data-nome="<?= htmlspecialchars($usuario['nome'], ENT_QUOTES) ?>"
                                    data-email="<?= htmlspecialchars($usuario['email'], ENT_QUOTES) ?>"
                                    data-tipo="<?= $usuario['tipo_usuario'] ?>"
                                    data-saldo="<?= $usuario['saldo'] ?>">
                                    <img src="./assetsPrivate/pen-nib.png" alt="logo de editar">
                                </button>


                                <button class="btndelete" data-id="<?= $usuario['id'] ?>">
                                    <img src="./assetsPrivate/file-x.png" alt="logo de apagar">
                                </button>


                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>


    <!-- Modal -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-labelledby="editarUsuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarUsuario" action="../update.php" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editarUsuarioModalLabel">Editar Usuário</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo</label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="comum">Comum</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="saldo" class="form-label">Saldo</label>
                            <input type="number" step="0.01" class="form-control" id="saldo" name="saldo" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Link do Bootstrap 5 (CSS + JS bundle com Popper) -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.addEventListener("DOMContentLoaded", () => {
            const tabela = document.querySelector(".table-Container");
            if (tabela) {
                tabela.classList.add("table-animate");
            }
        });
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === 'sucesso') {
            Swal.fire('Sucesso!', 'Dados Atualizados com sucesso!', 'success');


        } else if (status === 'erro_email_invalido') {
            Swal.fire('Erro!', 'Formato de email inválido', 'error');


        } else if (status === 'campos_vazios') {
            Swal.fire('Erro!', 'Os campos não podem estar vazios', 'error');

        } else if (status === 'sucess_deleted') {
            Swal.fire('Sucess!', 'Usuario deletado com sucesso', 'sucess');

        } else if (status === 'our_cont_deleted') {
            Swal.fire('Erro!', 'Você não pode deletar sua própria conta', 'error');

        } else if (status === 'inexistent_account') {
            Swal.fire('Erro!', 'Usuario não encontrado', 'error');

        } else if (status === 'invalid_id') {
            Swal.fire('Erro!', 'Id inexistente ou invalido', 'error');
        }

        // 🔥 Remove os parâmetros da URL depois de executar
        if (status) {
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        const btndelete = document.querySelector('.btndelete');
        const editarUsuarioModal = document.getElementById('editarUsuarioModal');

        editarUsuarioModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget; // botão que abriu o modal

            // pegar os dados do botão
            const id = button.getAttribute('data-id');
            const nome = button.getAttribute('data-nome');
            const email = button.getAttribute('data-email');
            const tipo = button.getAttribute('data-tipo');
            const saldo = button.getAttribute('data-saldo');

            // preencher inputs do modal
            editarUsuarioModal.querySelector('#nome').value = nome;
            editarUsuarioModal.querySelector('#email').value = email;
            editarUsuarioModal.querySelector('#tipo').value = tipo;
            editarUsuarioModal.querySelector('#saldo').value = saldo;

            // Se quiser, pode guardar o id em um input hidden para enviar depois no form
            let inputId = editarUsuarioModal.querySelector('#usuario_id');
            if (!inputId) {
                inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.id = 'usuario_id';
                inputId.name = 'usuario_id';
                editarUsuarioModal.querySelector('form').appendChild(inputId);
            }
            inputId.value = id;

        });

        document.querySelectorAll('.btndelete').forEach(botao => {
            botao.addEventListener('click', () => {
                const id = botao.getAttribute('data-id'); // correto: usa o próprio botão clicado

                // Aqui você pode adicionar a lógica de exclusão com SweetAlert2, por exemplo:
                Swal.fire({
                    title: 'Tem certeza?',
                    text: `Você quer deletar o usuário com ID ${id}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sim, deletar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redireciona para um arquivo PHP de exclusão
                        window.location.href = `../delete.php?id=${id}`;
                    }
                });
            });
        });
    </script>
</body>

</html>

<!-- PRECISO ADICIONAR ALGUMA ANIMAÇÃO NA TABELA E DEFINIR COMO TEMA AZUL OU ROXO OU ALGO MAIS VIBE O DASHBOARD MESMO -->