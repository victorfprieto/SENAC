<?php 
    require_once "valida_acesso.php";
    $perfil = $_SESSION['perfil'] ?? '';
    $isAdmin = ($perfil === 'Administrador');
    $isTecnicoOrAdmin = ($perfil === 'Administrador' || $perfil === 'Tecnico');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorialis — Painel de Serviços e Zeladoria</title>
    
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
            padding: 32px 20px;
            animation: gentleRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes gentleRise {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .row {
            width: 100%;
            max-width: 920px;
            display: flex;
            justify-content: center;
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
            padding: 40px 32px;
        }

        .card-body .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px 24px;
            justify-items: center;
            align-items: start;
            max-width: 100%;
        }

        .action-item {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s ease;
            width: 100%;
        }

        .action-item:hover {
            transform: translateY(-4px);
        }

        .action-icon-wrapper {
            width: 84px;
            height: 84px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(217, 182, 115, 0.12) 0%, rgba(217, 182, 115, 0.02) 65%, transparent 75%);
            border: 1px solid rgba(217, 182, 115, 0.2);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            margin-bottom: 14px;
            transition: all 0.3s ease;
        }

        .action-item:hover .action-icon-wrapper {
            border-color: var(--gold-warm);
            box-shadow: 0 10px 28px rgba(212, 175, 106, 0.2);
        }

        .card-body img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.4));
            opacity: 0.9;
            transition: opacity 0.2s ease;
        }

        .action-item:hover img {
            opacity: 1;
        }

        .action-label {
            font-size: 0.82rem;
            font-weight: 500;
            color: #d6dce5;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .action-item-placeholder {
            visibility: hidden;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .card-body .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .action-item-placeholder {
                display: none;
            }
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
                    Painel de Serviços e Zeladoria
                </div>
                <div class="card-body">
                    <div class="service-grid">
                        <!-- 1. Abrir Chamado (Visível para todos) -->
                        <div class="action-item">
                            <a href="abrir_chamado.php" title="Abrir Solicitação" style="text-decoration: none;">
                                <div class="action-icon-wrapper">
                                    <img src="img/abrir_chamado.png" alt="Abrir Chamado">
                                </div>
                            </a>
                            <p class="action-label">Abrir Chamado</p>
                        </div>

                        <!-- 2. Consultar Chamado (Visível para todos) -->
                        <div class="action-item">
                            <a href="consultar_chamado.php" title="Consultar Chamados" style="text-decoration: none;">
                                <div class="action-icon-wrapper">
                                    <img src="img/consultar_chamado.png" alt="Consultar Chamado">
                                </div>
                            </a>
                            <p class="action-label">Consultar Chamado</p>
                        </div>

                        <!-- 3. Editar Chamado (Visível para Adm ou Técnico) -->
                        <?php if ($isTecnicoOrAdmin): ?>
                        <div class="action-item">
                            <a href="editar_chamado.php" title="Editar Chamado" style="text-decoration: none;">
                                <div class="action-icon-wrapper">
                                    <img src="img/editar_chamado.png" alt="Editar Chamado">
                                </div>
                            </a>
                            <p class="action-label">Editar Chamado</p>
                        </div>
                        <?php else: ?>
                        <div class="action-item action-item-placeholder"></div>
                        <?php endif; ?>

                        <!-- 4. Autorizar Usuários (Visível apenas para Administrador) -->
                        <?php if ($isAdmin): ?>
                        <div class="action-item">
                            <a href="autorizar_usuario.php" title="Autorizar Usuários" style="text-decoration: none;">
                                <div class="action-icon-wrapper">
                                    <img src="img/autorizar_usuario.png" alt="Autorizar Usuários">
                                </div>
                            </a>
                            <p class="action-label">Autorizar Usuários</p>
                        </div>
                        <?php else: ?>
                        <div class="action-item action-item-placeholder"></div>
                        <?php endif; ?>

                        <!-- 5. Editar Usuários (Visível apenas para Administrador) -->
                        <?php if ($isAdmin): ?>
                        <div class="action-item">
                            <a href="usuario.php" title="Editar Usuários" style="text-decoration: none;">
                                <div class="action-icon-wrapper">
                                    <img src="img/editar_usuario.png" alt="Editar Usuários">
                                </div>
                            </a>
                            <p class="action-label">Editar Usuários</p>
                        </div>
                        <?php else: ?>
                        <div class="action-item action-item-placeholder"></div>
                        <?php endif; ?>

                        <!-- 6. Relatórios (Visível apenas para Administrador) -->
                        <?php if ($isAdmin): ?>
                        <div class="action-item">
                            <a href="relatorios.php" title="Relatórios" style="text-decoration: none;">
                                <div class="action-icon-wrapper">
                                    <img src="img/relatorios.png" alt="Relatórios">
                                </div>
                            </a>
                            <p class="action-label">Relatórios</p>
                        </div>
                        <?php else: ?>
                        <div class="action-item action-item-placeholder"></div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>