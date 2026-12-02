<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorialis — Private Concierge</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #07090e;
            --surface-glass: rgba(14, 18, 26, 0.65);
            --border-hairline: rgba(212, 175, 55, 0.15);
            --border-focus: rgba(212, 175, 55, 0.55);
            --gold-primary: #d4af37;
            --gold-light: #f3e5ab;
            --text-ivory: #f4f2ec;
            --text-muted: #8b92a2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-deep);
            background-image: 
                radial-gradient(circle at 50% 5%, rgba(212, 175, 55, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 50% 95%, rgba(20, 27, 42, 0.8) 0%, transparent 60%);
            color: var(--text-muted);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 440px;
        }

        .auth-card {
            background: var(--surface-glass);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid var(--border-hairline);
            border-radius: 36px;
            padding: 56px 44px;
            box-shadow: 
                0 50px 100px -20px rgba(0, 0, 0, 0.85),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.04);
            position: relative;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 42px;
        }

        .brand-emblem {
            height: 64px;
            width: auto;
            object-fit: contain;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.6));
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .brand-emblem:hover {
            transform: scale(1.03);
        }

        .auth-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.7rem;
            font-weight: 500;
            color: var(--text-ivory);
            line-height: 1.1;
            letter-spacing: 0.01em;
            margin-bottom: 6px;
        }

        .auth-header h1 span {
            color: var(--gold-primary);
            font-style: italic;
        }

        .auth-header p {
            font-size: 0.72rem;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: var(--text-muted);
            opacity: 0.7;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--text-ivory);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 8px;
            padding-left: 2px;
            opacity: 0.75;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            font-size: 0.92rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 300;
            color: var(--text-ivory);
            background-color: rgba(7, 9, 14, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 16px;
            outline: none;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .form-control:hover {
            border-color: rgba(212, 175, 55, 0.3);
            background-color: rgba(7, 9, 14, 0.6);
        }

        .form-control:focus {
            background-color: rgba(14, 18, 26, 0.9);
            border-color: var(--gold-primary);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.08);
        }

        .form-control::placeholder {
            color: #414756;
            font-weight: 300;
        }

        /* Rodapé do formulário unificado e delicado */
        .auth-footer-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 6px;
            margin-bottom: 30px;
            padding: 0 4px;
            font-size: 0.82rem;
        }

        .auth-footer-actions span {
            color: var(--text-muted);
            font-weight: 300;
        }

        .auth-footer-actions a {
            color: var(--gold-primary);
            text-decoration: none;
            font-weight: 400;
            letter-spacing: 0.02em;
            transition: all 0.25s ease;
        }

        .auth-footer-actions a:hover {
            color: var(--gold-light);
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .alert-box {
            background-color: rgba(220, 38, 38, 0.08);
            color: #fca5a5;
            font-size: 0.82rem;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 24px;
            border: 1px solid rgba(248, 113, 113, 0.15);
            text-align: center;
            font-weight: 300;
        }

        .alert-success-box {
            background-color: rgba(212, 175, 55, 0.06);
            color: #e6cfa0;
            font-size: 0.82rem;
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 24px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            text-align: center;
            font-weight: 300;
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 16px 24px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-align: center;
            color: #07090e;
            background: linear-gradient(135deg, #f3e5ab 0%, #d4af37 100%);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 10px 30px -8px rgba(212, 175, 55, 0.35);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #f9f1d0 0%, #e0bc45 100%);
            box-shadow: 0 14px 35px -8px rgba(212, 175, 55, 0.5);
        }

        .btn-submit:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <img src="img/help-desk-logo.png" alt="Logo Memorialis" class="brand-emblem">
                <h1>Memorial<span>is</span></h1>
            </div>

            <form action="valida_login.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Identificação / E-mail</label>
                    <input name="email" type="email" class="form-control" placeholder="nome@dominio.com" required autocomplete="email">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Credencial de Acesso</label>
                    <input name="senha" type="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                </div>

                <div class="auth-footer-actions">
                    <a href="cadastro.php">Cadastre-se</a>
                </div>

                <?php if (isset($_GET['login']) && $_GET['login'] === 'erro') { ?>
                    <div class="alert-box">Credenciais inválidas no registro.</div>
                <?php } ?>

                <?php if (isset($_GET['login']) && $_GET['login'] === 'erro2') { ?>
                    <div class="alert-box">Identificação necessária para prosseguir.</div>
                <?php } ?>

                <?php if (isset($_GET['usuario']) && $_GET['usuario'] === 'sucesso') { ?>
                    <div class="alert-success-box">Cadastro efetuado e aguardando validação.</div>
                <?php } ?>

                <button class="btn-submit" type="submit">Acessar Portal</button>
            </form>
        </div>
    </div>

</body>
</html>