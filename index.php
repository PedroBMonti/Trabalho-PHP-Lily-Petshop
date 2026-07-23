<?php
session_start();

if (isset($_SESSION['codigoUsuario'])) {
    header('Location: listarPets.php');
    exit;
}

header('Location: login.php');
exit;
