<?php
@session_start();

if(@$_SESSION['logado'] === TRUE && @$_SESSION['tipo'] == "admin")
{
  header('Location: administrativo/index.php');
}

if(@$_SESSION['logado'] === TRUE && @$_SESSION['tipo'] == "cliente")
{
  header('Location: cliente/index.php');
}

?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Entrar - Hot-Dog</title>
  <link href="resources/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <main class="d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-sm" style="width:380px; border-radius:12px;">
      <div class="card-body p-4">
        <h4 class="mb-3 fw-bold text-center">Entrar - Hot-Dog Brasília</h4>
        <form action="app/autenticacao/autenticar.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Senha</label>
            <input class="form-control" type="password" name="senha" required>
          </div>
          <button class="btn btn-success w-100 fw-bold" type="submit">Entrar</button>
        </form>
        <div class="text-center mt-3">
          <small class="text-muted">Não tem conta? <a href="cliente/cadastro.php">Cadastre-se</a></small>
        </div>
      </div>
    </div>
  </main>
</body>
</html>