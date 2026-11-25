<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Cemitério Memorial - Cadastro</title>
    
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
            margin-bottom: 0 !important;
        }

        .nav-brand-group {
            display: flex;
            align-items: center;
        }

        .navbar-nav {
            list-style: none;
            display: flex;
            align-items: center;
            margin-bottom: 0;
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

        .row-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .card-login {
            padding: 30px 0 0 0;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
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
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #d4af37;
            padding: 24px;
            border-bottom: 1px solid #2b3342;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-body {
            padding: 28px;
        }

        .form-group {
            margin-bottom: 16px;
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
            color: #ffffff;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23d4af37' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            padding-top: 10px;
            padding-bottom: 10px;
            padding-left: 14px;
            padding-right: 45px;
            height: auto;
            line-height: normal;
        }

        select.form-control option {
            color: #f1f5f9;
            padding: 10px;
        }

        .text-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
            font-size: 0.875rem;
            padding: 10px 14px;
            border-radius: 6px;
            margin-top: 12px;
            margin-bottom: 16px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            text-align: center;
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

    <nav>
        <div class="nav-brand-group">
            <a href="index.php" class="nav-brand">
                <img src="img/help-desk-logo.png" alt="Logo Memorialis">
            </a>
            <h1>Cemitério Memorial</h1>
        </div>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="index.php">VOLTAR</a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <div class="row-container">
            <div class="card-login">
                <div class="card">
                    <div class="card-header">
                        <span>Cadastre-se:</span>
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
                                <select name="perfil" class="form-control" required>
                                    <option value="">-- Selecione --</option>
                                    <option value="Usuario">Usuario</option>
                                    <option value="Tecnico">Tecnico</option>
                                    <option value="Administrador">Administrador</option>
                                </select>
                            </div>

                            <?php if(isset($_GET['email']) && $_GET['email'] === 'erro') { ?>
                                <div class="text-danger">O e-mail já está cadastrado!</div>
                            <?php } ?>

                            <?php if(isset($_GET['validaperfil']) && $_GET['validaperfil'] === 'erro') { ?>
                                <div class="text-danger">Selecione um perfil!</div>
                            <?php } ?>

                            <?php if(isset($_GET['usuario']) && $_GET['usuario'] === 'sucesso'){ ?>
                                <script>alert('Usuário cadastrado com sucesso!');</script>
                            <?php } else if(isset($_GET['usuario']) && $_GET['usuario'] != 'sucesso'){ ?>
                                <script>alert('Erro ao cadastrar usuário, contate o administrador');</script>
                            <?php } ?>

                            <button class="btn btn-info" type="submit">Salvar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>