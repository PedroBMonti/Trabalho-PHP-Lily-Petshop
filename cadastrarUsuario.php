<?php
$mensagem = "";
$nome = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require 'conexaoBD.php';

    $nome   = trim($_POST['nome'] ?? '');
    $senha  = trim($_POST['senha'] ?? '');
    $senha2 = trim($_POST['senha2'] ?? '');

    if ($nome === "" || $senha === "" || $senha2 === "") {
        $mensagem = "Por favor, preencha todos os campos.";
    }
    elseif ($senha !== $senha2) {
        $mensagem = "As senhas não conferem.";
    } else {
        $sql = "SELECT COUNT(*) AS total FROM usuario WHERE nome = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome]);
        $existe = $stmt->fetch()['total'];

        if ($existe > 0) {
            $mensagem = "Já existe um usuário com esse nome.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuario (nome, senha) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $hash]);

            $mensagem = "Usuário cadastrado! Vá para o login.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Cadastrar Usuário</title>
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

        .card-cadastro {
            width: 420px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 45px rgba(0, 0, 0, 0.35);
            background: #ffffff;
            animation: fadeIn 0.6s ease-in-out;
        }

        .card-header {
            padding: 28px 20px;
            background-color: #001c30 !important; /* alterado para o mesmo tom premium */
        }

        .card-body {
            padding: 32px 28px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .btn-primary {
            border-radius: 10px;
            padding: 10px;
            font-size: 17px;
            background-color: #001c30 !important; /* botão com o mesmo tom */
            border: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.93); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>

<body>

<div class="card card-cadastro">
    <div class="card-header text-white text-center">
        <h4>Faça já o seu cadastro! 🐶🐾</h4>
        <small>Crie sua conta para acessar o sistema</small>
    </div>

    <div class="card-body">
        <?php if ($mensagem): ?>
            <div class="alert alert-info text-center"><?php echo $mensagem; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Insira seu Nome</label>
                <input type="text" class="form-control" name="nome"
                       value="<?php echo htmlspecialchars($nome); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" class="form-control" name="senha">
            </div>

            <div class="mb-3">
                <label class="form-label">Repita a Senha</label>
                <input type="password" class="form-control" name="senha2">
            </div>

            <button class="btn btn-primary w-100">Cadastrar</button>
            <a href="login.php" class="btn btn-link w-100 mt-2 text-center">Voltar ao login</a>
        </form>
    </div>
</div>

</body>
</html>
