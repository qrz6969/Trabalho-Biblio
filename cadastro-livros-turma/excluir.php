<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM livros WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.html?msg=Livro excluído com sucesso!&tipo=success");
    exit;
}

header("Location: index.html");
?>