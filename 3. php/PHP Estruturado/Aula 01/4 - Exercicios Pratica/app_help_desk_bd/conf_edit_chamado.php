<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    $titulo = $_POST['titulo'];
    $categoria = $_POST['categoria'];
    $id_chamado = intval($_POST['id_chamado']);
    $descricaotecnico = $_POST['descricaotecnico'];
    $statuschamado = $_POST['status'];
    $valor = $_POST['valor'];

    // Atualização de dados no banco
    $sql = "UPDATE chamados SET 
                titulo = '$titulo', 
                categoria = '$categoria', 
                descricaotecnico = '$descricaotecnico', 
                statuschamado = '$statuschamado', 
                valor = '$valor' 
            WHERE id_chamado = $id_chamado";

    $res = $conexao->query($sql);

    if ($res === true) {
        header('location: editar_chamado.php?edicao=sucesso');
        exit;
    } else {
        header('location: editar_chamado.php?edicao=falha');
        exit;
    }
?>