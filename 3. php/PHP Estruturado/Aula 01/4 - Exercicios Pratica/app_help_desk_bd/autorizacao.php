<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    // TRAVA DE SEGURANÇA
    if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Administrador') {
        header("Location: home.php");
        exit;
    }

    $id_usuario = intval($_GET['id'] ?? 0);
    $autorizar = $_GET['autorizar'] ?? '';

    if ($id_usuario > 0) {
        if ($autorizar === 'simA') {
            $sql = "UPDATE usuarios SET perfil = 'Administrador' WHERE id_usuario = $id_usuario";
            $conexao->query($sql);
            header('location: autorizar_usuario.php?usuario=adm');
            exit;
        } 
        else if ($autorizar === 'simT') {
            $sql = "UPDATE usuarios SET perfil = 'Tecnico' WHERE id_usuario = $id_usuario";
            $conexao->query($sql);
            header('location: autorizar_usuario.php?usuario=tec');
            exit;
        } 
        else {
            $sql = "UPDATE usuarios SET perfil = 'Usuario' WHERE id_usuario = $id_usuario";
            $conexao->query($sql);
            header('location: autorizar_usuario.php?usuario=usuario');
            exit;
        }
    }

    header('Location: autorizar_usuario.php');
    exit;
?>