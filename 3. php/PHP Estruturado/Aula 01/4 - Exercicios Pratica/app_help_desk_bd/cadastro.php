<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Memorialis — Cadastro</title>
    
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

        nav {
            background: rgba(15, 21, 29, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 200, 146, 0.15);
            padding: 16px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            box-sizing: border-box;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .nav-brand-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        nav img {
            height: 42px;
            width: auto;
            display: block;
            border-radius: 50%;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
        }

        nav h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.45rem;
            letter-spacing: 0.03em;
            font-weight: 500;
            margin: 0;
            color: var(--ivory-text);
            line-height: 1;
        }

        .meu-menu-nav {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 24px;
            margin: 0;
            padding: 0;
        }

        .meu-menu-link {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--slate-muted);
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 50px;
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .meu-menu-link:hover {
            color: #10151c;
            background: linear-gradient(135deg, #f5e4bc 0%, #d9b46f 100%);
            border-color: rgba(212, 175, 106, 0.35);
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(212, 175, 106, 0.2);
            transform: translateY(-1px);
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

        .card-login {
            padding: 0;
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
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
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 500;
            color: var(--ivory-text);
            padding: 36px 36px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            letter-spacing: 0.02em;
        }

        .card-body {
            padding: 40px 36px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-control {
            width: 100%;
            padding: 15px 18px;
            font-size: 0.93rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 300;
            color: var(--ivory-text);
            background-color: var(--input-bg);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-control:hover {
            border-color: rgba(217, 182, 115, 0.35);
            background-color: rgba(8, 11, 16, 0.75);
        }

        .form-control:focus {
            background-color: rgba(14, 19, 27, 0.95);
            border-color: var(--gold-warm);
            box-shadow: 0 0 0 4px rgba(217, 182, 115, 0.12);
            color: var(--ivory-text);
        }

        .form-control::placeholder {
            color: #5b6575;
            font-weight: 300;
        }

        select.form-control {
            color: var(--ivory-text) !important;
            background-color: var(--input-bg) !important;
            cursor: pointer;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23d9b673' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 16px;
            padding: 15px 18px;
            padding-right: 45px;
            height: 54px !important;
            line-height: normal;
        }

        select.form-control option {
            background-color: #0f151d;
            color: var(--ivory-text);
            padding: 12px;
        }

        .text-danger {
            background-color: rgba(220, 38, 38, 0.09);
            color: #fca5a5;
            font-size: 0.83rem;
            padding: 13px 16px;
            border-radius: 14px;
            margin-top: 6px;
            margin-bottom: 22px;
            border: 1px solid rgba(248, 113, 113, 0.2);
            text-align: center;
            font-weight: 400;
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
        }

        .btn-info {
            color: #10151c;
            background: linear-gradient(135deg, #f2dfb3 0%, #d4af6a 100%);
            box-shadow: 0 4px 12px -2px rgba(212, 175, 106, 0.15);
            margin-top: 8px;
        }

        .btn-info:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #f5e4bc 0%, #d9b46f 100%);
            box-shadow: 0 6px 16px -2px rgba(212, 175, 106, 0.25);
            color: #10151c;
        }
    </style>
</head>

<body>

    <div class="marble-backdrop"></div>

    <nav>
        <div class="nav-brand-group">
            <a href="index.php" class="nav-brand">
                <img src="img/help-desk-logo.png" alt="Logo Cemitério">
            </a>
            <h1>Cemitério Memorial</h1>
        </div>

        <ul class="meu-menu-nav">
            <li>
                <a href="index.php" class="meu-menu-link">Voltar</a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <div class="row-container">
            <div class="card-login">
                <div class="card">
                    <div class="card-header">
                        <span>Cadastre-se</span>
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
                                    <option value="">Selecione o Perfil</option>
                                    <option value="Usuario">Usuário</option>
                                    <option value="Tecnico">Técnico</option>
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