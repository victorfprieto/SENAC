<?php
    require_once 'valida_acesso.php';
    require 'config.php';

    $id_usuario = intval($_POST['id'] ?? 0);
    $nome = $conexao->real_escape_string($_POST['nome'] ?? '');
    $email = $conexao->real_escape_string($_POST['email'] ?? '');
    $perfil = $conexao->real_escape_string($_POST['perfil'] ?? '');

    if ($id_usuario > 0) {
        $sql = "UPDATE usuarios SET nome='$nome', email='$email', perfil='$perfil' WHERE id_usuario = $id_usuario";
        $res = $conexao->query($sql);
        
        if($res === true) {
            header('location:usuario.php?edicao=sucesso');
            exit;
        }
    }

    header('location:usuario.php?edicao=falha');
    exit;
?>