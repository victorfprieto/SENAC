<?php
require_once "valida_acesso.php";
  require "config.php";
if($_SESSION['perfil']!='Adm'){
    $sql="SELECT * FROM chamados WHERE id_usuario={$_SESSION['id']}";

} else{
    $sql="SELECT * FROM chamados";
}
$res =$conexao->query($sql);
$qtd =$res->num_rows;
$sql ="SELECT * FROM usuarios";

$resusuarios=$conexao->query($sql);
$qtdusuarios=$resusuarios->num_rows;
?>

<html>
  <head>
    <meta charset="utf-8" />
    <title>Consulta- Memorialis</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="icon" href="img/help-desk-logo.png" type="image/x-icon">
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
            padding: 20px;
        }

        .row {
            width: 100%;
            max-width: 400px;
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
            padding: 28px 24px 22px 24px;
            border-bottom: 1px solid #2b3342;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .card-header h1 {
            font-family: 'Cinzel', serif;
            font-size: 20px;
            letter-spacing: 1px;
            font-weight: 600;
            color: #d4af37;
        }

        .card-header img {
            height: 120px;
            width: auto;
        }

        span {
            color: #e2e8f0;
        }

        .card-body {
            padding: 28px;
        }

        .form-group {
            margin-bottom: 16px;
        }
        select{
             width: 100%;
            padding: 12px 16px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            color: #f1f5f9;
            background-color: #14171f;
            border: 1px solid #323c50;
            border-radius: 8px;
            outline: none;
            transition: all 0.2s ease;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            color: #f1f5f9;
            background-color: #14171f;
            border: 1px solid #323c50;
            border-radius: 8px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background-color: #1c212c;
            border-color: #d4af37;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .text-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
            font-size: 0.875rem;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        a {
            text-decoration: none;
            color: #d4af37;
            transition: color 0.2s ease;
            
            
            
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

        .btn-info {
            background-color: #2b3342;
            color: #f1f5f9;
            
        }

        .btn-info:hover {
            background-color: #3b455c;
        }
    </style>
  </head>

  <body>

    <nav class="navbar navbar-dark bg-dark">
      <a class="navbar-brand" href="home.php">
        <img src="img/help-desk-logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
        Memorialis
      </a>
    </nav>

    <div class="container">    
      <div class="row">

        <div class="card-consultar-chamado">
          <div class="card">
            <div class="card-header">
             <h1>Consulta de Chamado</h1>
            </div>
            
            <div class="card-body">
              <?php while($row = $res->fetch_object()){ ?>
              <div class="card mb-3 bg-light">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row->titulo?></h5>
                    <h6 class="card-subtitle mb-2 text-muted">Categoria:<?php echo $row->categoria?></h5>
                    <p class="card-text">Descrição:<?php echo $row->descricao?></p>
                    <h6 class="card-subtitle mb-2 text-muted" style="text-align:right;">
<?php 
                    $idchamado = $row -> id_chamado;
                    $idusuario = $row -> id_usuario;
                    $resusuarios->data_seek(0);
while ($user =$resusuarios->fetch_object()){
    if ($user->id_usuario==$idusuario){
        echo '<p style=color:green;margin-bottom:2px;>Usuário:'. $user-> nome.'</p>';
    break;
    }
}
?>
</h6>
<h6 class="card-text" style="text-align:right;">Ordem de serviço:<?php echo $row->id_chamado?></h6>
</div>
              </div>
              <?php } ?>
              
              <div class="row mt-5">
                <div class="col-6">
                  <a class="btn btn-lg btn-warning btn-block" href="home.php">Voltar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>