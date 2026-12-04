<?php
    require_once "valida_acesso.php";
    require 'config.php';

    $id_chamado = intval($_GET['id'] ?? 0);

    if ($id_chamado > 0) {
        $sql = "DELETE FROM chamados WHERE id_chamado = $id_chamado";
        $conexao->query($sql);
    }

    header('Location: editar_chamado.php?delete=sucesso');
    exit;
?>