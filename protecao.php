<?php
session_start();

if (!isset($_SESSION['codigoUsuario'])) {
    header('Location: login.php');
    exit;
}

$nomeUsuarioLogado = $_SESSION['nomeUsuario'];
$codigoUsuarioLogado = $_SESSION['codigoUsuario'];
