<?php
require_once 'db.php';

if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de funcionário inválido. <a href='index.php'>Voltar para a listagem</a>");
}

$id = $_GET['id'];

// Usando prepared statement para evitar SQL Injection
$sql = "DELETE FROM funcionarios WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php');
    exit;
} else {
    die("Erro ao excluir funcionário: " . mysqli_error($conexao) . ". <a href='index.php'>Voltar para a listagem</a>");
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>