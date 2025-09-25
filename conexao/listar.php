<?php
require "db.php";

// Buscar usuários
$result = mysqli_query($conn, "SELECT id, nome, email FROM usuarios ORDER BY id DESC");

$usuarios = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $usuarios[] = $row;
    }
    mysqli_free_result($result);
}

mysqli_close($conn);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista de usuários</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        h2 {
            color: #0056b3;
        }
        .btn {
            padding: 8px 12px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            display: inline-block;
            margin-top: 10px;
        }
        .btn-add {
            background-color: #28a745;
        }
        .btn-add:hover {
            background-color: #218838;
        }
        .btn-edit {
            background-color: #007bff;
        }
        .btn-edit:hover {
            background-color: #0056b3;
        }
        .btn-delete {
            background-color: #dc3545;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
        .tabela {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 3px rgba(0,0,0,0.1);
            background-color: white;
        }
        .tabela th, .tabela td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .tabela th {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .tabela tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .tabela tr:hover {
            background-color: #f1f1f1;
        }
        .tabela td:last-child {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Usuários cadastrados</h2>
    <p><a href="form.html" class="btn btn-add">Cadastrar novo</a></p>

    <?php if (empty($usuarios)): ?>
        <p>Ninguém cadastrado ainda.</p>
    <?php else: ?>
        <table class="tabela">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= (int)$u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= (int)$u['id'] ?>" class="btn btn-edit">Editar</a>
                            <a href="excluir.php?id=<?= (int)$u['id'] ?>" 
                               class="btn btn-delete"
                               onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                                Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>