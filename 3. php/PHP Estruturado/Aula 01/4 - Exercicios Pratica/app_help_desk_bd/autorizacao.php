<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    // TRAVA DE SEGURANÇA: Apenas Administradores podem processar autorizações
    if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Administrador') {
        header("Location: home.php");
        exit;
    }

    $id_usuario = intval($_GET['id'] ?? 0);
    $autorizar = $_GET['autorizar'] ?? '';

    if ($id_usuario > 0) {
        $sql_busca = "SELECT perfil FROM usuarios WHERE id_usuario = $id_usuario";
        $res_busca = $conexao->query($sql_busca);
        if ($res_busca->num_rows > 0) {
            $user_info = $res_busca->fetch_object();
            
            if ($autorizar === 'sim') {
                $perfil_aprovado = $user_info->perfil; 
                
                $sql = "UPDATE usuarios SET perfil = '$perfil_aprovado' WHERE id_usuario = $id_usuario";
                $conexao->query($sql);
                
                if ($perfil_aprovado === 'Administrador') {
                    header('Location: autorizar_usuario.php?usuario=adm');
                } else {
                    header('Location: autorizar_usuario.php?usuario=tec');
                }
                exit;
            } 
            else if ($autorizar === 'nao') {
                $sql = "UPDATE usuarios SET perfil = 'Usuario' WHERE id_usuario = $id_usuario";
                $conexao->query($sql);
                header('Location: autorizar_usuario.php?usuario=usuario');
                exit;
            }
        }
    }

    header('Location: autorizar_usuario.php');
    exit;
?>