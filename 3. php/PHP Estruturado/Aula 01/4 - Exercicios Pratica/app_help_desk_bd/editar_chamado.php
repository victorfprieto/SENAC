<?php
    require_once "valida_acesso.php";
    require "config.php";

    // TRAVA DE SEGURANÇA: Se não for Adm ou Técnico, expulsa para a home!
    if (!isset($_SESSION['perfil']) || ($_SESSION['perfil'] !== 'Administrador' && $_SESSION['perfil'] !== 'Tecnico')) {
        header("Location: home.php");
        exit;
    }

    // Restringe os chamados caso não seja Administrador ou Técnico
    if($_SESSION['perfil'] != 'Administrador' && $_SESSION['perfil'] != 'Tecnico'){
        $sql = "SELECT * FROM chamados WHERE id_usuario = {$_SESSION['id']}";
    } else {
        $sql = "SELECT * FROM chamados";
    }
    $res = $conexao->query($sql);
    $qtd = $res->num_rows;

    $sql_usuarios = "SELECT * FROM usuarios";
    $resusuarios = $conexao->query($sql_usuarios);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <title>Gerenciar Chamados - Memorialis</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link rel="icon" href="img/help-desk-logo.png" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #14171f;
        color: #94a3b8;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .container {
        flex: 1;
        padding: 40px 20px;
        max-width: 1100px;
    }

    .table-responsive {
        overflow-x: auto;
        background-color: #1c212c;
        border: 1px solid #2b3342;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.7);
        padding: 20px;
    }

    .table {
        color: #cbd5e1;
        margin-bottom: 0;
    }

    .thead-light th {
        background-color: #14171f !important;
        color: #d4af37 !important;
        font-family: 'Cinzel', serif;
        border-color: #2b3342 !important;
        font-weight: 600;
        text-align: center;
    }

    td, th {
        text-align: center;
        border-color: #2b3342 !important;
        vertical-align: middle !important;
        font-size: 0.9rem;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-success {
        background-color: #d4af37;
        border-color: #d4af37;
        color: #14171f;
    }

    .btn-success:hover {
        background-color: #f3d060;
        border-color: #f3d060;
        color: #14171f;
    }

    .btn-danger {
        background-color: #7f1d1d;
        border-color: #7f1d1d;
        color: #fef2f2;
    }

    .btn-danger:hover {
        background-color: #991b1b;
        border-color: #991b1b;
    }

    .btn-voltar-container {
        display: flex;
        justify-content: center;
        margin-top: 24px;
    }

    .btn-voltar {
        background-color: #2b3342;
        color: #f1f5f9;
        border: 1px solid #323c50;
        padding: 10px 30px;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .btn-voltar:hover {
        background-color: #3b455c;
        color: #d4af37;
        text-decoration: none;
    }

    .alert-vazio {
        background-color: #1c212c;
        border: 1px solid #2b3342;
        color: #94a3b8;
        text-align: center;
        padding: 30px;
        border-radius: 12px;
        font-size: 1rem;
        margin-bottom: 20px;
    }

    @media (max-width: 1000px) {
      .hide-on-small { display: none; }
    }
    @media (max-width: 390px) {
      .hide-on-extra-small { display: none; }
    }
    @media (max-width: 300px) {
      .hide-on-very-small { display: none; }
    }
  </style>
</head>

<body>

    <?php include_once "header.php"; ?>

    <?php 
    if(isset($_GET['delete']) && $_GET['delete'] === 'sucesso') { 
        echo "<script>alert('Chamado excluído com sucesso!');</script>";
    }    

    if(isset($_GET['edicao']) && $_GET['edicao'] === 'sucesso') { 
        echo "<script>alert('Chamado editado com sucesso!');</script>";
    } else if(isset($_GET['edicao']) && $_GET['edicao'] === 'falha') {
        echo "<script>alert('Erro ao editar o chamado.');</script>";
    }
    ?>

    <div class="container">
        <?php
            if($qtd > 0){
                print "<div class='table-responsive'>";
                print "<table class='table table-hover table-bordered table-sm'>";
                print "<thead class='thead-light'>";
                print "<tr>";
                print "<th scope='col'>ID</th>";
                print "<th scope='col' class='hide-on-very-small'>Título</th>";
                print "<th scope='col' class='hide-on-small'>Categoria</th>";
                print "<th scope='col' class='hide-on-small'>Descrição do Usuário</th>";
                print "<th scope='col' class='hide-on-small'>Descrição do Técnico</th>";
                print "<th scope='col' class='hide-on-small'>Status</th>";
                print "<th scope='col' class='hide-on-small'>Usuário</th>";
                print "<th scope='col'>Editar</th>";
                print "<th scope='col' class='hide-on-extra-small'>Excluir</th>";
                print "</tr>";
                print "</thead>";
                print "<tbody>";

                while($row = $res->fetch_object()){
                    print "<tr>";
                    print "<td>#" . $row->id_chamado . "</td>";
                    print "<td class='hide-on-very-small' style='color: #f1f5f9; font-weight: 500;'>" . $row->titulo . "</td>";
                    print "<td class='hide-on-small'>" . $row->categoria . "</td>";
                    print "<td class='hide-on-small'>" . $row->descricao . "</td>";
                    print "<td class='hide-on-small'>" . ($row->descricaotecnico ?? '-') . "</td>";
                    print "<td class='hide-on-small'>" . ucfirst($row->statuschamado ?? 'Aberto') . "</td>";                    

                    $idusuario = $row->id_usuario;
                    $resusuarios->data_seek(0); 
                    while ($user = $resusuarios->fetch_object()){
                        if ($user->id_usuario == $idusuario){
                            print "<td class='hide-on-small' style='color: #4ade80; font-weight: 500;'>" . $user->nome . "</td>";
                            break;
                        }
                    }
                    
                    // Botão de editar disponível apenas para Adm ou Tecnico
                    if (isset($_SESSION['perfil']) && ($_SESSION['perfil'] === 'Administrador' || $_SESSION['perfil'] === 'Tecnico')) {
                        print "<td><button class='btn btn-success btn-sm' onclick=\"location.href='edit_chamado.php?id=". $row->id_chamado . "';\">Editar</button></td>";
                    } else {
                        print "<td><span style='color: #64748b;'>-</span></td>";
                    }

                    print "<td class='hide-on-extra-small'><button class='btn btn-danger btn-sm' onclick=\"confirmDeletion(". $row->id_chamado . ");\">Excluir</button></td>";
                    print "</tr>";        
                }
                print "</tbody>";
                print "</table>";
                print "</div>";
            } else {
                print "<div class='alert-vazio'>Nenhum chamado encontrado.</div>";
            }
        ?>

        <div class="btn-voltar-container">
            <a href="home.php" class="btn btn-voltar">Voltar</a>
        </div>
    </div>

    <script>
    function confirmDeletion(id) {
        if (confirm("Você realmente deseja excluir este chamado?")) {
            window.location.href = 'deletar_chamado.php?id=' + id;
        }
    }
    </script>

</body>
</html>