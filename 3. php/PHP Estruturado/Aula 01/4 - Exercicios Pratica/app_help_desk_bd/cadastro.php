<html>
<head>
  <meta charset="utf-8" />
  <title>Memorialis</title>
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

        nav {
            background-color: #1c212c;
            border-bottom: 1px solid #2b3342;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        nav img {
            height: 42px;
            width: auto;
        }

        nav h1 {
            font-family: 'Cinzel', serif;
            font-size: 18px;
            letter-spacing: 1px;
            font-weight: 600;
            margin-left: 8px;
            color: #d4af37;
        }

        .nav-brand-group {
            display: flex;
            align-items: center;
        }

        .navbar-nav {
            list-style: none;
            display: flex;
            align-items: center;
        }

        .nav-link {
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            color: #94a3b8;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: #d4af37;
            background-color: #2b3342;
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
            max-width: 600px;
        }

        .card {
            background-color: #1c212c;
            border: 1px solid #2b3342;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.7);
            overflow: hidden;
}

        .card-header {
            background-color: #1c212c;
            text-align: center;
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: #d4af37;
            padding: 24px;
            border-bottom: 1px solid #2b3342;
        }

        .card-body {
            padding: 40px 24px;
        }

        .card-body .row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 48px;
            max-width: 100%;
        }

        .card-body .row div {
            text-align: center;
        }

        .card-body img {
            width: 72px;
            height: auto;
            transition: transform 0.2s ease, opacity 0.2s ease;
            opacity: 0.85;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.5));
        }

        .card-body img:hover {
            transform: translateY(-4px);
            opacity: 1;
        }
        h1{
             font-family: 'Cinzel', serif;
            font-size: 18px;
            letter-spacing: 1px;
            font-weight: 600;
            margin-left: 8px;
            color: #d4af37;
        }
    </style>
</head>

<body>

  <nav class="navbar navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php">
      
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="index.php">VOLTAR</a>
      </li>
    </ul>
  </nav>

  <div class="container">
    <div class="row">
      <div class="card-login">
        <div class="card">
          <div class="card-header">
            Cadastre-se:
            <img src="img/usuarios.png" style="margin-left: 175px; width:35px" alt="">
          </div>
          <div class="card-body">
            <form action="valida_cadastro.php" method="POST">
              <div class="form-group">
                <input name="nome" type="text" class="form-control" placeholder="Nome Completo" required autofocus>
              </div>              
              <div class="form-group">
                <input name="email" type="email" class="form-control" placeholder="E-mail" required>
              </div>
              <div class="form-group">
                <input name="senha" type="password" class="form-control" placeholder="Senha" required>
              </div>
              <div class="form-group">
                <select name="perfil" class="form-control">
                    <option style="text-align: center;">-- Selecione --</option>
                    <option>Usuario</option>
                    <option>Tecnico</option>
                    <option>Administrador</option>
                </select>
                <?php 

                if(isset($_GET['email']) && $_GET['email']==='erro') { ?>
            <div class="text-danger" style="text-align: center;"> O e-mail já está cadastrado!</div>
            <?php } ?>
            <?php
                if(isset($_GET['validaperfil']) && $_GET['validaperfil']==='erro') { ?>
                 <div class="text-danger" style="text-align:center;">Selecione um perfil!</div>
            <?php };?>
            <?php
             if(isset($_GET['usuario']) && $_GET['usuario']==='sucesso'){ ?>
 <script> alert('Usuário cadastrado!')</script>
 <?php }
  else if(isset($_GET['usuario']) && $_GET['usuario']!='sucesso'){?>
 <script>alert('Erro ao cadastrar usuário, contate o administrador');</script>
<?php } ?>
</div>
<button class="btn btn-lg btn-info btn-block" type="submit">Salvar</button>
    </form>
    </div>
    </div>
    </div>
   </div>
   </body>

</html>