<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    if (!isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Administrador') {
        header("Location: home.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Memorialis — Chamados em Andamento</title>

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
            overflow-x: hidden;
            overflow-y: hidden;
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
            max-width: 1140px;
            margin: 0 auto;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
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

        .total-header {
            text-align: left !important;
            color: var(--gold-soft);
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            padding-left: 16px !important;
            background-color: rgba(10, 14, 20, 0.85) !important;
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

        @media (max-width: 1000px) {
            .hide-on-small { display: none; }
        }
    </style>
</head>

<body>
  <div class="marble-backdrop"></div>

  <?php include_once "header.php"; ?>

  <div class="container">
    <?php
        $sql = "SELECT count(statuschamado) as 'Total' FROM chamados WHERE statuschamado ='Andamento'";
        $res = $conexao->query($sql);
        $row = $res->fetch_assoc(); 
        $total = $row['Total'];

        $sql = "SELECT * FROM chamados WHERE statuschamado ='Andamento'";
        $res = $conexao->query($sql);
        $qtd = $res->num_rows;

        $sql = "SELECT * FROM usuarios";
        $resusuarios = $conexao->query($sql);

        if($qtd > 0){
            print "<div class='table-responsive'>";
            print "<table class='table table-hover table-bordered table-sm'>";
            print "<thead class='thead-light'>";
            print "<tr>";
            print "<th colspan='5' class='total-header'>Total de chamados em andamento: $total</th>";
            print "</tr>";
            print "<tr>";
            print "<th scope='col'>ID Chamado</th>";
            print "<th scope='col'>Título</th>";
            print "<th scope='col' class='hide-on-small'>Categoria</th>";
            print "<th scope='col' class='hide-on-small'>Descrição</th>";
            print "<th scope='col'>Usuário</th>";
            print "</tr>";
            print "</thead>";
            print "<tbody>";

            while($row = $res->fetch_object()){
                print "<tr>";
                print "<td style='font-weight: 500;'>#" . $row -> id_chamado . "</td>";
                print "<td style='color: var(--ivory-text); font-weight: 500;'>" . $row -> titulo . "</td>";
                print "<td class='hide-on-small' style='color: var(--slate-muted);'>" . $row -> categoria . "</td>";
                print "<td class='hide-on-small' style='color: var(--slate-muted); text-align: left;'>" . $row -> descricao . "</td>";
                
                $idusuario = $row -> id_usuario;
                $resusuarios->data_seek(0);
                $nomeUsuario = "Desconhecido";
                while ($user = $resusuarios->fetch_object()){
                    if ($user -> id_usuario == $idusuario){
                        $nomeUsuario = $user -> nome;
                        break;
                    }
                }
                print "<td style='color: var(--gold-soft); font-weight: 500;'>" . $nomeUsuario . "</td>";
                print "</tr>";
            }
            print "</tbody>";
            print "</table>";
            print "</div>";
        } else {
            print "<div class='alert-vazio'>Nenhum chamado em andamento no momento.</div>";
        }
    ?>

    <div class="btn-voltar-container">
        <a href="relatorios.php" class="btn-voltar">Voltar</a>
    </div>
  </div>
</body>
</html>