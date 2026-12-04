<?php
    require_once "valida_acesso.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8" />
        <title>Memorialis — Abrir Chamado</title>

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

            .container {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 32px 20px;
                animation: gentleRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            @keyframes gentleRise {
                from { opacity: 0; transform: translateY(16px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .row {
                width: 100%;
                max-width: 520px;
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
                width: 100%;
            }

            .card-header {
                background-color: transparent;
                text-align: center;
                font-family: 'Cormorant Garamond', serif;
                font-size: 2rem;
                font-weight: 500;
                color: var(--ivory-text);
                padding: 36px 24px 24px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
                letter-spacing: 0.02em;
            }

            .card-body {
                padding: 40px 36px;
            }

            .form-group {
                margin-bottom: 22px;
            }

            label {
                display: block;
                font-size: 0.72rem;
                font-weight: 500;
                color: #d6dce5;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                margin-bottom: 8px;
                padding-left: 4px;
            }

            select, .form-control {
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

            textarea.form-control {
                resize: vertical;
                min-height: 110px;
            }

            select option {
                background-color: #0f151d;
                color: var(--ivory-text);
            }

            .form-control:hover, select:hover {
                border-color: rgba(217, 182, 115, 0.35);
                background-color: rgba(8, 11, 16, 0.75);
            }

            .form-control:focus, select:focus {
                background-color: rgba(14, 19, 27, 0.95);
                border-color: var(--gold-warm);
                box-shadow: 0 0 0 4px rgba(217, 182, 115, 0.12);
                color: var(--ivory-text);
            }

            .form-control::placeholder {
                color: #5b6575;
                font-weight: 300;
            }

            .text-danger {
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

            .text-success {
                background-color: rgba(74, 222, 128, 0.1);
                color: #4ade80;
                font-size: 0.83rem;
                padding: 13px 16px;
                border-radius: 14px;
                margin-bottom: 22px;
                border: 1px solid rgba(74, 222, 128, 0.25);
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
                text-decoration: none;
            }

            .btn-info {
                color: #10151c;
                background: linear-gradient(135deg, #f2dfb3 0%, #d4af6a 100%);
                box-shadow: 0 4px 12px -2px rgba(212, 175, 106, 0.15);
            }

            .btn-info:hover {
                transform: translateY(-1px);
                background: linear-gradient(135deg, #f5e4bc 0%, #d9b46f 100%);
                box-shadow: 0 6px 16px -2px rgba(212, 175, 106, 0.25);
            }

            .btn-secondary {
                background-color: rgba(255, 255, 255, 0.04);
                color: var(--slate-muted);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .btn-secondary:hover {
                background-color: rgba(255, 255, 255, 0.08);
                color: var(--ivory-text);
                border-color: rgba(255, 255, 255, 0.15);
            }

            .actions {
                display: flex;
                gap: 14px;
                margin-top: 28px;
            }
        </style>
    </head>

    <body>

        <div class="marble-backdrop"></div>

        <?php include_once "header.php"; ?>

        <div class="container">
            <div class="row">
                <div class="card">
                    <div class="card-header">
                        Abertura de Chamado
                    </div>
                    <div class="card-body">
                        <form action="registra.php" method="POST">
                            <div class="form-group">
                                <label>Título</label>
                                <input type="text" name="titulo" class="form-control" placeholder="Digite o título do chamado" required autofocus>
                            </div>
                            <div class="form-group">
                                <label>Categoria</label>
                                <select name="categoria" class="form-control" required>
                                    <option value="">Selecione uma opção</option>
                                    <option value="Manutenção da tumba">Manutenção da tumba</option>
                                    <option value="Jardinagem / Paisagismo">Jardinagem / Paisagismo</option>
                                    <option value="Administrativo / Documentação">Administrativo / Documentação</option>
                                    <option value="Outros">Outros</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Descrição</label>
                                <textarea name="descricao" class="form-control" rows="3" placeholder="Descreva o problema ou solicitação" required></textarea>
                            </div>

                            <?php if(isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso'){ ?>
                                <div class="text-success">Chamado aberto com sucesso!</div>
                            <?php } ?>

                            <?php if(isset($_GET['cadastro']) && $_GET['cadastro'] === 'falha'){ ?>
                                <div class="text-danger">Erro de inserção de chamado no banco, entre em contato com o administrador!</div>
                            <?php } ?>
                            
                            <div class="actions">
                                <a href="home.php" class="btn btn-secondary">Voltar</a>
                                <button class="btn btn-info" type="submit">Abrir</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>