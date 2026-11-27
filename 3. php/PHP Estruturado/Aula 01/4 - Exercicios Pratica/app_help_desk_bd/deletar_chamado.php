<?php
    require_once "valida_acesso.php";
    require 'config.php';

    // Captura e protege o ID enviado pela URL
    $id_chamado = intval($_GET['id'] ?? 0);

    if ($id_chamado > 0) {
        // Executa a exclusão no banco de dados
        $sql = "DELETE FROM chamados WHERE id_chamado = $id_chamado";
        $conexao->query($sql);
    }

    // Redireciona de volta para a listagem informando o sucesso
    header('Location: editar_chamado.php?delete=sucesso');
    exit;
?>