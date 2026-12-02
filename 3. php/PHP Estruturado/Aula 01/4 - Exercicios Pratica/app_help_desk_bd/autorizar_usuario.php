<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    // TRAVA DE SEGURANÇA: Apenas Administradores podem acessar esta página
    if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Administrador') {
        header("Location: home.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Autorizar Usuários - Memorialis</title>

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
            max-width: 1000px;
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
            margin: 2px;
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
            .hide-on-small {
                display: none;
            }
        }

    </style>
</head>

<body>

    <?php include_once "header.php"; ?>

    <?php
        if(isset($_GET['usuario']) && $_GET['usuario'] == 'adm'){
            echo "<script>alert('Usuário autorizado como Administrador com sucesso!');</script>";
        } else if(isset($_GET['usuario']) && $_GET['usuario'] == 'tec') {
            echo "<script>alert('Usuário autorizado como Técnico com sucesso!');</script>";
        } else if(isset($_GET['usuario']) && $_GET['usuario'] == 'usuario') {
            echo "<script>alert('Solicitação rejeitada. O perfil foi alterado para Usuário comum.');</script>";
        }
    ?>

    <div class="container">
        <?php
            $sql = "SELECT * FROM usuarios WHERE perfil = 'Pendente_Adm' OR perfil = 'Pendente_Tec'";
            $res = $conexao->query($sql);
            $qtd = $res->num_rows;

            if($qtd > 0){
                print "<div class='table-responsive'>";
                print "<table class='table table-hover table-bordered table-sm'>";
                print "<thead class='thead-light'>";
                print "<tr>";
                print "<th scope='col'>ID</th>";
                print "<th scope='col'>Usuário</th>";
                print "<th scope='col' class='hide-on-small'>E-mail</th>";
                print "<th scope='col' class='hide-on-small'>Perfil Solicitado</th>";
                print "<th scope='col'>Ações / Autorizar</th>";
                print "</tr>";
                print "</thead>";
                print "<tbody>";

                while($row = $res->fetch_object()){
                    print "<tr>";
                    print "<td>#" . $row->id_usuario . "</td>";
                    print "<td style='color: #f1f5f9; font-weight: 500;'>" . $row->nome . "</td>";
                    print "<td class='hide-on-small'>" . $row->email . "</td>";
                    
                    $perfil_solicitado = ($row->perfil == 'Pendente_Adm') ? 'Administrador' : 'Técnico';
                    print "<td class='hide-on-small'>" . $perfil_solicitado . "</td>";
            
                    if ($row->perfil == 'Pendente_Adm'){
                        print "<td>
                                <button class='btn btn-success btn-sm' onclick=\"location.href='autorizacao.php?id=". $row->id_usuario . "&autorizar=simA';\">Aprovar</button>
                                <button class='btn btn-danger btn-sm' onclick=\"location.href='autorizacao.php?id=". $row->id_usuario . "&autorizar=nao';\">Rejeitar</button>
                                </td>"; 
                    } 
                    else if ($row->perfil == 'Pendente_Tec'){
                        print "<td>
                                <button class='btn btn-success btn-sm' onclick=\"location.href='autorizacao.php?id=". $row->id_usuario . "&autorizar=simT';\">Aprovar</button>
                                <button class='btn btn-danger btn-sm' onclick=\"location.href='autorizacao.php?id=". $row->id_usuario . "&autorizar=nao';\">Rejeitar</button>
                                </td>";
                    }

                    print "</tr>";        
                }
                print "</tbody>";
                print "</table>";
                print "</div>";
            } else {
                print "<div class='alert-vazio'>Nenhum cadastro pendente de autorização no momento.</div>";
            }
        ?>

        <div class="btn-voltar-container">
            <a href="home.php" class="btn btn-voltar">Voltar</a>
        </div>
    </div>

</body>
</html>