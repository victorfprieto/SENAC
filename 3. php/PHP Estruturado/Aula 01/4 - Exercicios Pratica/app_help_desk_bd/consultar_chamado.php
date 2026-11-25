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

<html>
  <head>
    <meta charset="utf-8" />
    <title>Consulta - Memorialis</title>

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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .row-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card-consultar-chamado {
            width: 100%;
            max-width: 650px;
        }

        .card {
            background-color: #1c212c;
            border: 1px solid #2b3342;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.7);
            overflow: hidden;
        }

        .card-header {
            background-color: #1c212c;
            text-align: center;
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #d4af37;
            padding: 24px;
            border-bottom: 1px solid #2b3342;
        }

        .card-header h1 {
            font-family: 'Cinzel', serif;
            font-size: 20px;
            letter-spacing: 1px;
            font-weight: 600;
            color: #d4af37;
            margin: 0;
        }

        .card-body {
            padding: 28px;
        }

        .chamado-item {
            background-color: #14171f !important;
            border: 1px solid #323c50 !important;
            border-radius: 8px !important;
            margin-bottom: 16px;
        }

        .chamado-item .card-body {
            padding: 20px;
        }

        .card-title {
            color: #f1f5f9;
            font-family: 'Inter', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .card-subtitle {
            color: #94a3b8 !important;
            font-size: 0.9rem;
        }

        .card-text {
            color: #cbd5e1;
            font-size: 0.95rem;
            margin-top: 8px;
        }

        a {
            text-decoration: none;
            color: #d4af37;
            transition: color 0.2s ease;
        }

        a:hover {
            color: #f3d060;
            text-decoration: underline;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px 16px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            text-align: center;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-warning {
            background-color: #2b3342;
            color: #f1f5f9;
            border: 1px solid #323c50;
        }

        .btn-warning:hover {
            background-color: #3b455c;
            color: #d4af37;
        }
    </style>
  </head>

  <body>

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
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-top: 1px solid #2b3342; padding-top: 10px;">
                        <h6 class="card-text" style="margin: 0; font-size: 0.85rem; color: #64748b;">
                            Ordem de serviço: #<?php echo $row->id_chamado; ?>
                        </h6>
                        
                        <h6 class="card-subtitle mb-0" style="text-align: right;">
                            <?php 
                            $idchamado = $row->id_chamado;
                            $idusuario = $row->id_usuario;
                            $resusuarios->data_seek(0);
                            while ($user = $resusuarios->fetch_object()){
                                if ($user->id_usuario == $idusuario){
                                    echo '<span style="color: #4ade80; font-size: 0.85rem; font-weight: 500;">Usuário: '. $user->nome .'</span>';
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
                  <a class="btn btn-lg btn-warning btn-block" href="home.php">Voltar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>