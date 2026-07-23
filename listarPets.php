<?php
require 'protecao.php';
require 'conexaoBD.php';

$sql = "SELECT * FROM pet WHERE codigoUsuario = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$codigoUsuarioLogado]);
$lista = $stmt->fetchAll();
?>
<?php include 'cabecalho.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #002b5b 0%, #003b73 100%);
        font-family: "Segoe UI", sans-serif;
        min-height: 100vh;
    }

    .card-lista {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 12px 45px rgba(0,0,0,0.35);
        animation: fadeIn 0.6s ease-in-out;
        margin-top: 40px;
        margin-bottom: 40px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }

    .titulo-lista {
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 0;
        color: #003b73;
    }

    .btn-primary {
        border-radius: 10px;
        padding: 8px 15px;
    }

    .table {
        margin-top: 15px;
        border-radius: 12px;
        overflow: hidden;
    }

    .table thead th {
        text-align: center;
        vertical-align: middle;
        font-weight: 600;
        background-color: #0d6efd !important;
        color: white !important;
    }

    .table tbody td {
        vertical-align: middle;
    }

    .acoes-btns a {
        margin-right: 6px;
        border-radius: 8px;
    }
</style>

<div class="container">
<div class="card-lista">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="titulo-lista">Meus Pets Cadastrados 🐶🐾</h3>
        <a href="cadastrarPet.php" class="btn btn-primary">Insira um Novo Pet</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th style="width: 90px;">ID pet</th>
                    <th>Nome do Pet</th>
                    <th style="width: 200px;">Telefone para Contato</th>
                    <th style="width: 180px;">Ações</th>
                </tr>
            </thead>
            <tbody>

                <?php if (count($lista) === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center">Você ainda não cadastrou nenhum pet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lista as $pet): ?>
                        <tr>
                            <td class="text-center"><?= $pet['codigo'] ?></td>
                            <td><?= htmlspecialchars($pet['nomePet']) ?></td>
                            <td class="text-center"><?= $pet['telefoneContato'] ?></td>
                            <td class="text-center acoes-btns">
                                <a href="editarPet.php?codigo=<?= $pet['codigo'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="excluirPet.php?codigo=<?= $pet['codigo'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Excluir este pet?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>
</div>

</body>
</html>
