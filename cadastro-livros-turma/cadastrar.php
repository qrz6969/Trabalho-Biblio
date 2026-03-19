<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $autor  = trim($_POST['autor']);
    $aluno  = trim($_POST['aluno']);
    $status = $_POST['status'];

    if (!empty($titulo) && !empty($autor) && !empty($aluno)) {
        $stmt = $pdo->prepare("INSERT INTO livros (titulo, autor, aluno, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$titulo, $autor, $aluno, $status]);

        header("Location: index.html?msg=Livro cadastrado com sucesso!&tipo=success");
    } else {
        header("Location: index.html?msg=Preencha todos os campos!&tipo=danger");
    }
    exit;
}
?>