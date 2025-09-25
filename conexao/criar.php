<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Funcionário</title>
    <style>
        body { font-family: sans-serif; }
        form { width: 400px; margin: 20px 0; }
        label, input, select { display: block; margin-bottom: 10px; }
        input[type="submit"] { padding: 10px; background-color: green; color: white; border: none; cursor: pointer; }
        a { text-decoration: none; color: blue; margin-left: 10px; }
    </style>
</head>
<body>

    <h1>Cadastrar novo funcionário</h1>

    <form action="salvar.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="telefone">Telefone:</label>
        <input type="tel" id="telefone" name="telefone" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>

        <label for="cargo">Cargo:</label>
        <input type="text" id="cargo" name="cargo" required>

        <label for="turno">Turno:</label>
        <select id="turno" name="turno" required>
            <option value="">Selecione um turno</option>
            <option value="Manhã">Manhã</option>
            <option value="Tarde">Tarde</option>
            <option value="Noite">Noite</option>
        </select>

        <input type="submit" value="Salvar">
        <a href="index.php">Voltar</a>
    </form>

</body>
</html>