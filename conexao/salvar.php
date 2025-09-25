<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $cargo = $_POST['cargo'] ?? '';
    $turno = $_POST['turno'] ?? '';
     $criado_em = $_POST['data de criação'] ?? '';

    // Validações
    if (empty($nome) || empty($telefone) || empty($email) || empty($cargo) || empty($turno)) {
        die("Todos os campos são obrigatórios. <a href='criar.php'>Voltar</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Formato de e-mail inválido. <a href='criar.php'>Voltar</a>");
    }

    $turnosValidos = ['Manhã', 'Tarde', 'Noite'];
    if (!in_array($turno, $turnosValidos)) {
        die("Turno inválido. <a href='criar.php'>Voltar</a>");
    }

    // Usando prepared statement para evitar SQL Injection
    $sql = "INSERT INTO funcionarios (nome, telefone, email, cargo, turno) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);

    if ($stmt === false) {
        die("Erro ao preparar a consulta: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, 'sssss', $nome, $telefone, $email, $cargo, $turno);
    
    if (mysqli_stmt_execute($stmt)) {
        // Redirecionar para a página de listagem
        header('Location: index.php');
        exit;
    } else {
        // Tratar erro de e-mail duplicado
        if (mysqli_errno($conexao) === 1062) {
            die("Erro: O e-mail informado já está cadastrado. <a href='criar.php'>Voltar</a>");
        } else {
            die("Erro ao inserir funcionário: " . mysqli_error($conexao) . ". <a href='criar.php'>Voltar</a>");
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexao);
} else {
    // Se a página for acessada diretamente sem POST
    header('Location: criar.php');
    exit;
}
?>