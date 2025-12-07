<?php
$database = "localhost";
$usuario = "root";
$senha = "";
$banco = "cadastro";

$conexao = new mysqli($database , $usuario , $senha , $banco);

if ($conexao -> connect_error)
{
    die ("Erro conexão" . $conexao -> connect_error);
}

?>