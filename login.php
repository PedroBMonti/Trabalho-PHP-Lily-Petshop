<?php
session_start();

if (isset($_SESSION['codigoUsuario'])) {
    header('Location: listarPets.php');
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require 'conexaoBD.php';

    $nome = trim($_POST['nome']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuario WHERE nome = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['codigoUsuario'] = $user['codigoUsuario'];
        $_SESSION['nomeUsuario'] = $user['nome'];

        header('Location: listarPets.php');
        exit;
    } else {
        $erro = "Nome ou senha incorretos.";
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Login - Petshop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #002b5b 0%, #003b73 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Segoe UI", sans-serif;
        }

        .card-login {
            width: 400px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 45px rgba(0, 0, 0, 0.35);
            background: #ffffff;
            animation: fadeIn 0.6s ease-in-out;
        }

        .card-header {
            padding: 28px 20px;
            background-color: #001c30 !important; /* mesmo tom da navbar */
        }

        .card-body {
            padding: 32px 28px;
        }

        .btn-primary {
            border-radius: 10px;
            padding: 10px;
            font-size: 17px;
            background: #001c30 !important; /* botão com o mesmo tom */
            border: none;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .title-big {
            font-size: 1.7rem;
            font-weight: bold;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>

<body>

<div class="card card-login">
    <div class="card-header text-white text-center">
        <h4 class="title-big">Lily Petshop 🐶🐾</h4>
        <small>Sistema de Cadastro para o seu melhor aumigo</small>
    </div>

    <div class="card-body">

        <?php if ($erro): ?>
            <div class="alert alert-danger text-center"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Usuário</label>
                <input type="text" name="nome" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Entrar</button>
        </form>

        <a href="cadastrarUsuario.php" class="btn btn-link w-100 mt-2">Criar conta</a>

    </div>
</div>

</body>
</html>
