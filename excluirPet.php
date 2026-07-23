<?php
require 'protecao.php';
require 'conexaoBD.php';

$codigo = $_GET['codigo'];

$sql = "DELETE FROM pet WHERE codigo = ? AND codigoUsuario = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$codigo, $codigoUsuarioLogado]);

header('Location: listarPets.php');
exit;
