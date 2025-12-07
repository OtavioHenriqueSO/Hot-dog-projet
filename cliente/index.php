<?php
session_start();

if ($_SESSION['logado'] === FALSE) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['tipo'] !== 'cliente') {
    header("Location: ../index.php");
    exit;
}
?>

<h2>Painel do Cliente</h2>
<p>Olá, <?php echo $_SESSION['nome']; ?>!</p>

<a href="../app/autenticacao/logout.php">Sair</a>
