<?php
session_start(); //inicia a seção (obrigatorio para acessar ou destruir)
session_unset(); // limpa todas as variaveis de seção
session_destroy(); // destroi a seção completamente

// redirecionando para tela de login
header("Location: ../public/login.html");
exit();
?>