<?php
require_once 'db.php';

$sql = "SELECT id, nome, telefone, email, cargo, turno FROM funcionarios ";
$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    die("Erro na consulta: " . mysqli_error($conexao));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Funcionários</title>
    <style>
        :root {
            --bg-color: #f4f7f9;
            --container-bg: #ffffff;
            --main-text-color: #34495e;
            --heading-color: #2c3e50;
            --table-header-bg: #4a698a;
            --table-text-color: #fcfcfc;
            --table-row-hover: #eaf1f7;
            --border-color: #e3e8ee;
            --btn-add-bg: #3498db;
            --btn-add-hover: #2980b9;
            --btn-edit-bg: #2ecc71;
            --btn-edit-hover: #27ae60;
            --btn-delete-bg: #e74c3c;
            --btn-delete-hover: #c0392b;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--main-text-color);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 20px auto;
            background-color: var(--container-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: var(--heading-color);
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin-bottom: 25px;
            text-decoration: none;
            background-color: var(--btn-add-bg);
            color: #fff;
            border-radius: 6px;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: var(--btn-add-hover);
            transform: translateY(-2px);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background-color: var(--table-header-bg);
            color: var(--table-text-color);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border: 1px solid var(--border-color);
        }

        th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9fbfd;
        }

        tbody tr:hover {
            background-color: var(--table-row-hover);
            transition: background-color 0.2s ease;
        }

        .actions a {
            text-decoration: none;
            margin-right: 8px;
            padding: 8px 14px;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .actions .edit-btn {
            background-color: var(--btn-edit-bg);
            color: #fff;
        }

        .actions .edit-btn:hover {
            background-color: var(--btn-edit-hover);
            transform: translateY(-1px);
        }

        .actions .delete-btn {
            background-color: var(--btn-delete-bg);
            color: #fff;
        }
        
        .actions .delete-btn:hover {
            background-color: var(--btn-delete-hover);
            transform: translateY(-1px);
        }
        
        .no-data-msg {
            text-align: center;
            padding: 25px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-top: 20px;
            font-style: italic;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            table, thead, tbody, th, td, tr { 
                display: block; 
            }
            thead tr { 
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr { border: 1px solid #ccc; margin-bottom: 15px; border-radius: 8px; overflow: hidden; }
            td { 
                border: none;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }
            td:before { 
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: calc(50% - 30px);
                padding-right: 10px;
                white-space: nowrap;
                font-weight: 600;
                text-align: left;
                color: #5d748f;
            }
            .actions {
                text-align: center;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Agenda de Funcionários</h1>
        <a href="criar.php" class="btn">Cadastrar novo</a>
        
        <div class="table-container">
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>E-mail</th>
                            <th>Cargo</th>
                            <th>Turno</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($funcionario = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td data-label="ID"><?php echo htmlspecialchars($funcionario['id']); ?></td>
                                <td data-label="Nome"><?php echo htmlspecialchars($funcionario['nome']); ?></td>
                                <td data-label="Telefone"><?php echo htmlspecialchars($funcionario['telefone']); ?></td>
                                <td data-label="E-mail"><?php echo htmlspecialchars($funcionario['email']); ?></td>
                                <td data-label="Cargo"><?php echo htmlspecialchars($funcionario['cargo']); ?></td>
                                <td data-label="Turno"><?php echo htmlspecialchars($funcionario['turno']); ?></td>
                                
                                <td data-label="Ações" class="actions">
                                    <a href="editar.php?id=<?php echo htmlspecialchars($funcionario['id']); ?>" class="edit-btn">Editar</a>
                                    <a href="excluir.php?id=<?php echo htmlspecialchars($funcionario['id']); ?>" class="delete-btn" onclick="return confirm('Tem certeza que deseja excluir este funcionário?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data-msg">Nenhum funcionário cadastrado.</p>
            <?php endif; ?>
        </div>

        <?php mysqli_close($conexao); ?>
    </div>
</body>
</html>