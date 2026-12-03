<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorialis — Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-canvas: #0c1117;
            --bg-glow-warm: rgba(218, 184, 118, 0.09);
            --bg-glow-sage: rgba(56, 82, 86, 0.16);
            --card-surface: rgba(19, 26, 35, 0.72);
            --card-border: rgba(226, 200, 146, 0.18);
            --gold-warm: #d9b673;
            --gold-soft: #edd6a6;
            --ivory-text: #f7f4ee;
            --slate-muted: #9aa4b2;
            --input-bg: rgba(10, 14, 20, 0.45);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            background-image: 
                radial-gradient(ellipse 80% 50% at 50% -10%, var(--bg-glow-warm) 0%, transparent 70%),
                radial-gradient(circle at 15% 85%, var(--bg-glow-sage) 0%, transparent 55%),
                radial-gradient(circle at 85% 80%, rgba(217, 182, 115, 0.04) 0%, transparent 50%);
            color: var(--slate-muted);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            overflow-x: hidden;
        }

        .portal-container {
            width: 100%;
            max-width: 460px;
            animation: gentleRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes gentleRise {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .portal-card {
            background: var(--card-surface);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid var(--card-border);
            border-radius: 32px;
            padding: 48px 44px 44px;
            box-shadow: 
                0 32px 64px -16px rgba(0, 0, 0, 0.65),
                0 0 40px -10px rgba(217, 182, 115, 0.06),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.07);
            position: relative;
        }

        /* Aura suave atrás do logotipo */
        .emblem-halo {
            position: relative;
            width: 84px;
            height: 84px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(217, 182, 115, 0.14) 0%, rgba(217, 182, 115, 0.02) 65%, transparent 75%);
            border: 1px solid rgba(217, 182, 115, 0.22);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }

        .brand-emblem {
            height: 66px;
            width: 66px;
            object-fit: contain;
            border-radius: 50%;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .emblem-halo:hover .brand-emblem {
            transform: scale(1.05);
        }

        .portal-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .portal-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.75rem;
            font-weight: 500;
            color: var(--ivory-text);
            line-height: 1.05;
            letter-spacing: 0.01em;
            margin-bottom: 10px;
        }

        .portal-header h1 span {
            color: var(--gold-warm);
            font-style: italic;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 500;
            color: #d6dce5;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
            padding-left: 4px;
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
            background-color: rgba(10, 14, 20, 0.65);
        }

        .form-control:focus {
            background-color: rgba(15, 21, 30, 0.9);
            border-color: var(--gold-warm);
            box-shadow: 0 0 0 4px rgba(217, 182, 115, 0.12);
        }

        .form-control::placeholder {
            color: #5b6575;
            font-weight: 300;
        }

        .alert-box {
            background-color: rgba(220, 38, 38, 0.09);
            color: #fca5a5;
            font-size: 0.83rem;
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 22px;
            border: 1px solid rgba(248, 113, 113, 0.2);
            text-align: center;
            font-weight: 400;
        }

        .alert-success-box {
            background-color: rgba(217, 182, 115, 0.1);
            color: var(--gold-soft);
            font-size: 0.83rem;
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 22px;
            border: 1px solid rgba(217, 182, 115, 0.25);
            text-align: center;
            font-weight: 400;
        }

        .btn-submit {
            display: block;
            width: 100%;
            margin-top: 8px;
            padding: 16px 24px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-align: center;
            color: #10151c;
            background: linear-gradient(135deg, #f2dfb3 0%, #d4af6a 100%);
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 10px 25px -6px rgba(212, 175, 106, 0.35);
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #f5e4bc 0%, #d9b46f 100%);
            box-shadow: 0 6px 16px -2px rgba(212, 175, 106, 0.25);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .portal-footer {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            text-align: center;
            font-size: 0.84rem;
            color: var(--slate-muted);
            font-weight: 300;
        }

        .portal-footer a {
            color: var(--gold-warm);
            text-decoration: none;
            font-weight: 500;
            margin-left: 4px;
            transition: color 0.25s ease;
        }

        .portal-footer a:hover {
            color: var(--gold-soft);
            text-underline-offset: 4px;
        }
    </style>
</head>
<body>

    <div class="portal-container">
        <div class="portal-card">
            <div class="portal-header">
                <div class="emblem-halo">
                    <img src="img/help-desk-logo.png" alt="Logo Memorialis" class="brand-emblem">
                </div>
                <h1>Memorial<span>is</span></h1>
            </div>

            <form action="valida_login.php" method="POST">
                <div class="form-group">
                    <label class="form-label">E-mail de acesso</label>
                    <input name="email" type="email" class="form-control" placeholder="nome@dominio.com" required autocomplete="email">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Senha</label>
                    <input name="senha" type="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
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

                <button class="btn-submit" type="submit">Entrar</button>
            </form>

            <div class="portal-footer">
                Ainda não possui acesso? <a href="cadastro.php">Cadastre-se</a>
            </div>
        </div>
    </div>

</body>
</html>