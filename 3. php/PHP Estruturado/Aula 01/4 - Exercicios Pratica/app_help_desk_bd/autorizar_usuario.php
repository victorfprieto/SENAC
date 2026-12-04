<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    // TRAVA DE SEGURANÇA
    if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Administrador') {
        header("Location: home.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Memorialis — Autorizar Usuários</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="icon" href="img/help-desk-logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #07090c;
            --card-surface: rgba(15, 21, 29, 0.85);
            --card-border: rgba(226, 200, 146, 0.18);
            --gold-warm: #d9b673;
            --gold-soft: #edd6a6;
            --ivory-text: #f7f4ee;
            --slate-muted: #9aa4b2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            color: var(--slate-muted);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: hidden;
            overflow-x: hidden;
            position: relative;
        }

        .marble-backdrop {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-color: var(--bg-canvas);
            background-image: 
                linear-gradient(rgba(7, 9, 12, 0.82), rgba(7, 9, 12, 0.82)), 
                url('img/fundo_marmore.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container {
            flex: 1;
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            animation: gentleRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes gentleRise {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            background: var(--card-surface);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            box-shadow: 
                0 32px 64px -16px rgba(0, 0, 0, 0.8),
                0 0 40px -10px rgba(217, 182, 115, 0.05),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.07);
            padding: 24px;
        }

        .table {
            color: var(--ivory-text);
            margin-bottom: 0;
            width: 100%;
        }

        .thead-light th {
            background-color: rgba(10, 14, 20, 0.7) !important;
            color: var(--gold-warm) !important;
            font-family: 'Cormorant Garamond', serif !important;
            font-size: 1.15rem;
            letter-spacing: 0.02em;
            border-color: rgba(255, 255, 255, 0.08) !important;
            font-weight: 500;
            text-align: center;
        }

        td, th {
            text-align: center;
            border-color: rgba(255, 255, 255, 0.06) !important;
            vertical-align: middle !important;
            font-size: 0.88rem;
            padding: 14px 10px !important;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.78rem;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: all 0.3s ease;
            margin: 2px;
        }

        .btn-success {
            background: linear-gradient(135deg, #f2dfb3 0%, #d4af6a 100%);
            border: none;
            color: #10151c;
            box-shadow: 0 4px 12px rgba(212, 175, 106, 0.15);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #f5e4bc 0%, #d9b46f 100%);
            color: #10151c;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(212, 175, 106, 0.25);
        }

        .btn-danger {
            background-color: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(248, 113, 113, 0.3);
            color: #fca5a5;
        }

        .btn-danger:hover {
            background-color: rgba(220, 38, 38, 0.3);
            border-color: rgba(248, 113, 113, 0.5);
            color: #ffffff;
        }

        .btn-voltar-container {
            display: flex;
            justify-content: center;
            margin-top: 28px;
            width: 100%;
        }

        .btn-voltar {
            background-color: rgba(255, 255, 255, 0.04);
            color: var(--slate-muted);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 14px 32px;
            font-weight: 500;
            font-size: 0.85rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border-radius: 14px;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            text-decoration: none;
        }

        .btn-voltar:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: var(--ivory-text);
            border-color: rgba(255, 255, 255, 0.15);
            text-decoration: none;
        }

        .alert-vazio {
            width: 100%;
            background: var(--card-surface);
            backdrop-filter: blur(28px);
            border: 1px solid var(--card-border);
            color: var(--slate-muted);
            text-align: center;
            padding: 40px;
            border-radius: 20px;
            font-size: 0.95rem;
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

    <div class="marble-backdrop"></div>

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
                    print "<td style='font-weight: 500;'>#" . $row->id_usuario . "</td>";
                    print "<td style='color: var(--ivory-text); font-weight: 500;'>" . $row->nome . "</td>";
                    print "<td class='hide-on-small' style='color: var(--slate-muted);'>" . $row->email . "</td>";
                    
                    $perfil_solicitado = ($row->perfil == 'Pendente_Adm') ? 'Administrador' : 'Técnico';
                    print "<td class='hide-on-small' style='color: var(--gold-soft); font-weight: 500;'>" . $perfil_solicitado . "</td>";
            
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