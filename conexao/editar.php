<?php
require_once 'db.php';

// Validar se o ID foi passado na URL
if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de funcionário inválido. <a href='index.php'>Voltar para a listagem</a>");
}

$id = $_GET['id'];

// Usar prepared statement para buscar o funcionário
$sql = "SELECT * FROM funcionarios WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$funcionario = mysqli_fetch_assoc($resultado);

if (!$funcionario) {
    die("Funcionário não encontrado. <a href='index.php'>Voltar para a listagem</a>");
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Funcionário</title>
    <style>
        body { font-family: sans-serif; }
        form { width: 400px; margin: 20px 0; }
        label, input, select { display: block; margin-bottom: 10px; }
        input[type="submit"] { padding: 10px; background-color: blue; color: white; border: none; cursor: pointer; }
        a { text-decoration: none; color: blue; margin-left: 10px; }
    </style>
</head>
<body>

    <h1>Editar funcionário</h1>

    <form action="atualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($funcionario['id']); ?>">

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($funcionario['nome']); ?>" required>

        <label for="telefone">Telefone:</label>
        <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($funcionario['telefone']); ?>" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($funcionario['email']); ?>" required>

        <label for="cargo">Cargo:</label>
        <input type="text" id="cargo" name="cargo" value="<?php echo htmlspecialchars($funcionario['cargo']); ?>" required>

        <label for="turno">Turno:</label>
        <select id="turno" name="turno" required>
            <option value="Manhã" <?php if($funcionario['turno'] == 'Manhã') echo 'selected'; ?>>Manhã</option>
            <option value="Tarde" <?php if($funcionario['turno'] == 'Tarde') echo 'selected'; ?>>Tarde</option>
            <option value="Noite" <?php if($funcionario['turno'] == 'Noite') echo 'selected'; ?>>Noite</option>
        </select>

        <input type="submit" value="Atualizar">
        <a href="index.php">Voltar</a>
    </form>

</body>
</html>