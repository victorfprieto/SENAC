<?php
require_once "valida_acesso.php";
require "config.php";

if($_SESSION['perfil'] != 'Administrador'){
    $sql = "SELECT * FROM chamados WHERE id_usuario = {$_SESSION['id']}";
} else{
    $sql = "SELECT * FROM chamados";
}
$res = $conexao->query($sql);
$qtd = $res->num_rows;

$sql = "SELECT * FROM usuarios";
$resusuarios = $conexao->query($sql);
$qtdusuarios = $resusuarios->num_rows;
?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8" />
    <title>Memorialis — Consulta de Chamados</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="icon" href="img/help-desk-logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-canvas: #07090c;
            --card-surface: rgba(15, 21, 29, 0.82);
            --card-border: rgba(226, 200, 146, 0.18);
            --gold-warm: #d9b673;
            --gold-soft: #edd6a6;
            --ivory-text: #f7f4ee;
            --slate-muted: #9aa4b2;
            --input-bg: rgba(8, 11, 16, 0.6);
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            animation: gentleRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes gentleRise {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .row-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card-consultar-chamado {
            width: 100%;
            max-width: 680px;
        }

        .card {
            background: var(--card-surface);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid var(--card-border);
            border-radius: 32px;
            box-shadow: 
                0 32px 64px -16px rgba(0, 0, 0, 0.8),
                0 0 40px -10px rgba(217, 182, 115, 0.05),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.07);
            overflow: hidden;
        }

        .card-header {
            background-color: transparent;
            text-align: center;
            padding: 36px 24px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .card-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            letter-spacing: 0.02em;
            font-weight: 500;
            color: var(--ivory-text);
            margin: 0;
        }

        .card-body {
            padding: 36px;
        }

        .chamado-item {
            background: rgba(10, 14, 20, 0.5) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 16px !important;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .chamado-item:hover {
            border-color: rgba(217, 182, 115, 0.25) !important;
            background: rgba(10, 14, 20, 0.75) !important;
        }

        .chamado-item .card-body {
            padding: 24px;
        }

        .card-title {
            color: var(--ivory-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.05rem;
            font-weight: 600;
        }

        .card-subtitle {
            color: var(--slate-muted) !important;
            font-size: 0.85rem;
        }

        .card-text {
            color: #d6dce5;
            font-size: 0.92rem;
            margin-top: 10px;
            font-weight: 300;
        }

        a {
            text-decoration: none;
            color: var(--gold-warm);
            transition: color 0.25s ease;
        }

        a:hover {
            color: var(--gold-soft);
            text-decoration: underline;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 16px 24px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-align: center;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            text-decoration: none;
        }

        .btn-secondary-custom {
            background-color: rgba(255, 255, 255, 0.04);
            color: var(--slate-muted);
            border: 1px solid rgba(255, 255, 255, 0.08);
            outline: none !important;
            box-shadow: none !important;
        }

        .btn-secondary-custom:hover, 
        .btn-secondary-custom:focus, 
        .btn-secondary-custom:active {
            background-color: rgba(255, 255, 255, 0.08) !important;
            color: var(--ivory-text) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            text-decoration: none;
            outline: none !important;
            box-shadow: none !important;
        }
    </style>
  </head>

  <body>

    <div class="marble-backdrop"></div>

    <?php include_once "header.php"; ?>

    <div class="container">    
      <div class="row-container">
        <div class="card-consultar-chamado">
          <div class="card">
            <div class="card-header">
              <h1>Consulta de Chamados</h1>
            </div>
            
            <div class="card-body">
              <?php while($row = $res->fetch_object()){ ?>
              <div class="card chamado-item">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row->titulo; ?></h5>
                    <h6 class="card-subtitle mb-2">Categoria: <?php echo $row->categoria; ?></h6>
                    <p class="card-text"><strong>Descrição:</strong> <?php echo $row->descricao; ?></p>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; border-top: 1px solid rgba(255, 255, 255, 0.06); padding-top: 12px;">
                        <h6 class="card-text" style="margin: 0; font-size: 0.8rem; color: #5b6575;">
                            Ordem de serviço: #<?php echo $row->id_chamado; ?>
                        </h6>
                        
                        <h6 class="card-subtitle mb-0" style="text-align: right;">
                            <?php 
                            $idchamado = $row->id_chamado;
                            $idusuario = $row->id_usuario;
                            $resusuarios->data_seek(0);
                            while ($user = $resusuarios->fetch_object()){
                                if ($user->id_usuario == $idusuario){
                                    echo '<span style="color: var(--gold-soft); font-size: 0.82rem; font-weight: 500;">Usuário: '. $user->nome .'</span>';
                                    break;
                                }
                            }
                            ?>
                        </h6>
                    </div>
                </div>
              </div>
              <?php } ?>
              
              <div class="row mt-4" style="margin: 0;">
                <div class="col-12 px-0">
                  <a class="btn btn-lg btn-secondary-custom btn-block" href="home.php">Voltar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>