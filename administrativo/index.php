<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<h2>Painel do Administrador</h2>
<p>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</p>

<a href="../app/autenticacao/logout.php">Sair</a>
