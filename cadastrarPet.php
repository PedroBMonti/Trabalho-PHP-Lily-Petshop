<?php
require 'protecao.php';
require 'conexaoBD.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nomePet = trim($_POST['nomePet']);
    $tel = trim($_POST['telefoneContato']);

    if ($nomePet !== "" && $tel !== "") {

        $sql = "INSERT INTO pet (nomePet, telefoneContato, codigoUsuario)
                VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nomePet, $tel, $codigoUsuarioLogado]);

        header("Location: listarPets.php");
        exit;
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>
<?php include 'cabecalho.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #002b5b 0%, #003b73 100%);
        font-family: "Segoe UI", sans-serif;
        min-height: 100vh;
    }

    .card-cadastro-pet {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px 28px;
        box-shadow: 0 12px 45px rgba(0,0,0,0.35);
        animation: fadeIn 0.6s ease-in-out;
        margin-top: 40px;
        margin-bottom: 40px;
    }

    .titulo-cadastro {
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #003b73;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px;
    }

    .btn-primary, .btn-secondary {
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 0.95rem;
    }

    .btn-success {
        border-radius: 10px;
        padding: 8px 16px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<div class="container">
    <div class="card-cadastro-pet">

        <h3 class="titulo-cadastro">Faça o Cadastro do seu novo aumigo! 🐶🐾</h3>

        <?php if ($erro): ?>
            <div class="alert alert-danger text-center"><?= $erro; ?></div>
        <?php endif; ?>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Nome do Pet</label>
                <input type="text" name="nomePet" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Telefone do Dono</label>
                <input type="text" name="telefoneContato" id="telefoneContato" class="form-control" required>
            </div>

            <button class="btn btn-success">Salvar</button>
            <a href="listarPets.php" class="btn btn-secondary ms-2">Cancelar</a>
        </form>
    </div>
</div>

<script>
$(document).ready(function(){
    $('#telefoneContato').mask('(00) 00000-0000');
});
</script>

</div>
</body>
</html>
