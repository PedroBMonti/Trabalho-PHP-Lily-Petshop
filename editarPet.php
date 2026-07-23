<?php
require 'protecao.php';
require 'conexaoBD.php';

$codigo = $_GET['codigo'] ?? null;

if (!$codigo) {
    header('Location: listarPets.php');
    exit;
}

$sql = "SELECT * FROM pet WHERE codigo = ? AND codigoUsuario = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$codigo, $codigoUsuarioLogado]);
$pet = $stmt->fetch();

if (!$pet) {
    header('Location: listarPets.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nomePet'] ?? '');
    $tel  = trim($_POST['telefoneContato'] ?? '');

    if ($nome !== '' && $tel !== '') {
        $sql = "UPDATE pet SET nomePet = ?, telefoneContato = ? 
                WHERE codigo = ? AND codigoUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $tel, $codigo, $codigoUsuarioLogado]);
    }

    header('Location: listarPets.php');
    exit;
}
?>
<?php include 'cabecalho.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #002b5b 0%, #003b73 100%);
        font-family: "Segoe UI", sans-serif;
        min-height: 100vh;
    }

    .card-editar {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px 28px;
        box-shadow: 0 12px 45px rgba(0,0,0,0.35);
        animation: fadeIn 0.6s ease-in-out;
        margin-top: 40px;
        margin-bottom: 40px;
    }

    .titulo-editar {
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

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<div class="container">
    <div class="card-editar">
        <h3 class="titulo-editar">Edite as informações do seu Pet 🐶</h3>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nome do Pet</label>
                <input 
                    type="text" 
                    name="nomePet" 
                    class="form-control"
                    value="<?= htmlspecialchars($pet['nomePet']); ?>" 
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Telefone</label>
                <input 
                    type="text" 
                    id="telefoneContato" 
                    name="telefoneContato" 
                    class="form-control"
                    value="<?= htmlspecialchars($pet['telefoneContato']); ?>" 
                    required
                >
            </div>

            <button class="btn btn-primary">Atualizar</button>
            <a class="btn btn-secondary ms-2" href="listarPets.php">Cancelar</a>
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
