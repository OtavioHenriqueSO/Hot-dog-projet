<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente - HotDog System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Seu CSS custom -->
    <link rel="stylesheet" href="style.css">

</head>
<body class="bg-light">

    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        
        <div class="card shadow-lg p-4" style="max-width: 450px; width: 100%; border-radius: 18px;">

            <div class="text-center mb-4">
                <h2 class="fw-bold">Cadastro de Cliente</h2>
                <p class="text-muted">Preencha seus dados para continuar</p>
            </div>

            <form action="banco.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nome completo</label>
                    <input type="text" name="nome" class="form-control form-control-lg" required placeholder="Digite seu nome">
                </div>

                <div class="mb-3">
                    <label class="form-label">CPF</label>
                    <input type="text" name="cpf" class="form-control form-control-lg" required placeholder="000.000.000-00">
                </div>

                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control form-control-lg" required placeholder="seuemail@gmail.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="senha" class="form-control form-control-lg" required placeholder="Crie sua senha">
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm custom-btn">
                    Cadastrar
                    <?php

                     header("Location: login.php");

                    ?>
                </button>

            </form>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
