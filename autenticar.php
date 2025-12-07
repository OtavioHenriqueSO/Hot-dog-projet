<?php
session_start();
include_once "conect.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha' LIMIT 1";
$result = $conexao->query($sql);

if ($result->num_rows > 0) {

    $usuario = $result->fetch_assoc();

    $_SESSION['id'] = $usuario['id'];
    $_SESSION['nome'] = $usuario['nome'];
    $_SESSION['tipo'] = $usuario['tipo'];

    if ($usuario['tipo'] === "admin") {
        header("Location: paineladm.php");
    } else {
        header("Location: cliente.php");
    }

} else {
    echo "Email ou senha incorretos!";
}

$conexao->close();
?>
