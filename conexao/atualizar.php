<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $cargo = $_POST['cargo'] ?? '';
    $turno = $_POST['turno'] ?? '';

    // Validações
    if (!is_numeric($id) || empty($nome) || empty($telefone) || empty($email) || empty($cargo) || empty($turno)) {
        die("Dados inválidos. <a href='index.php'>Voltar</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Formato de e-mail inválido. <a href='editar.php?id=$id'>Voltar</a>");
    }

    $turnosValidos = ['Manhã', 'Tarde', 'Noite'];
    if (!in_array($turno, $turnosValidos)) {
        die("Turno inválido. <a href='editar.php?id=$id'>Voltar</a>");
    }

    // Usando prepared statement
    $sql = "UPDATE funcionarios SET nome = ?, telefone = ?, email = ?, cargo = ?, turno = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sql);

    if ($stmt === false) {
        die("Erro ao preparar a consulta: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, 'sssssi', $nome, $telefone, $email, $cargo, $turno, $id);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: index.php');
        exit;
    } else {
        if (mysqli_errno($conexao) === 1062) {
            die("Erro: O e-mail informado já está cadastrado para outro funcionário. <a href='editar.php?id=$id'>Voltar</a>");
        } else {
            die("Erro ao atualizar funcionário: " . mysqli_error($conexao) . ". <a href='editar.php?id=$id'>Voltar</a>");
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexao);
} else {
    header('Location: index.php');
    exit;
}
?>