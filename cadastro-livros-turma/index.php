<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros da Turma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center mb-4">📚 Livros da Turma</h1>

    <!-- Formulário de Cadastro -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Cadastrar Novo Livro
        </div>
        <div class="card-body">
            <form action="cadastrar.php" method="POST">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Título do Livro</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Autor</label>
                        <input type="text" name="autor" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Aluno</label>
                        <input type="text" name="aluno" class="form-control" placeholder="Seu nome" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Lendo">Lendo</option>
                            <option value="Lido">Já Li</option>
                            <option value="Quero ler">Quero Ler</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100">Cadastrar Livro</button>
            </form>
        </div>
    </div>

    <!-- Lista de Livros -->
    <h2>Livros Cadastrados</h2>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Aluno</th>
                <th>Status</th>
                <th>Data</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM livros ORDER BY data_cadastro DESC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['titulo']}</td>";
                echo "<td>{$row['autor']}</td>";
                echo "<td>{$row['aluno']}</td>";
                echo "<td><span class='badge bg-". ($row['status']=='Lido' ? 'success' : ($row['status']=='Lendo' ? 'warning' : 'info')) ."'>{$row['status']}</span></td>";
                echo "<td>" . date('d/m/Y H:i', strtotime($row['data_cadastro'])) . "</td>";
                echo "<td><a href='excluir.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Excluir este livro?')\">Excluir</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>