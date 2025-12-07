<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'cliente') {
    header("Location: login.php");
    exit;
}
?>

<h2>Painel do Cliente</h2>
<p>Olá, <?php echo $_SESSION['nome']; ?>!</p>

<a href="logout.php">Sair</a>
