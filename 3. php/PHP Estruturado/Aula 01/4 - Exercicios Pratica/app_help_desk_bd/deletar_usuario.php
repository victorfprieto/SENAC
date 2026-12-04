<?php
    require_once 'valida_acesso.php';
    require 'config.php';

    $id_usuario = intval($_GET['id'] ?? 0);

    if ($id_usuario > 0) {
        $sql = "DELETE FROM usuarios WHERE id_usuario = $id_usuario";
        $res = $conexao->query($sql);
        
        if($res === true) {
            header('location:usuario.php?delete=sucesso');
            exit;
        }
    }

    header('location:usuario.php?delete=falha');
    exit;
?>