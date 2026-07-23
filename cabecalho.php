<?php
if (!isset($nomeUsuarioLogado)) {
    $nomeUsuarioLogado = "Usuário";
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Petshop - Sistema</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Mask Plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

    <style>
        /* Estilo da navbar premium */
        .navbar-pet {
            background: #001c30 !important; /* azul bem escuro premium */
            box-shadow: 0 4px 12px rgba(0,0,0,0.45);
            padding: 12px 20px;
        }

        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .navbar-usuario {
            font-size: 0.95rem;
            color: #d9e6ff;
        }

        .btn-sair {
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.9rem;
        }

        .container-pagina {
            margin-top: 40px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-pet">
  <div class="container-fluid">

    <span class="navbar-brand">Lily Petshop🐶🐾</span>

    <div class="ms-auto d-flex align-items-center">
      <span class="navbar-usuario me-3">
        Bem vindo(a) <strong><?php echo $nomeUsuarioLogado; ?>🐾🐾</strong>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sair">Sair</a>
    </div>

  </div>
</nav>

<div class="container container-pagina">
