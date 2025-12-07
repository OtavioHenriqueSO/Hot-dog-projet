<?php
include_once "../../database/conect.php";

$nome = $_POST["nome"];
$cpf = $_POST["cpf"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "INSERT INTO usuarios (nome,cpf,email,senha,tipo) VALUES ('$nome','$cpf' , '$email' ,'$senha', 'cliente' )";

if ($conexao->query($sql) === TRUE){
    echo "Registro Inserido com Sucesso";

} else {
    echo "Erro ao inserir: " . $conexao-> error;

}
$conexao->close();


?>