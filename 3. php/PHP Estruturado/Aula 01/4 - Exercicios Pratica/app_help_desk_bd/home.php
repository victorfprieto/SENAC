<?php 
    require_once "valida_acesso.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cemitério Memorial - Menu Principal</title>
    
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
            padding: 20px;
        }

        .row {
            width: 100%;
            max-width: 800px;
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
            gap: 36px;
            max-width: 100%;
            flex-wrap: wrap;
        }

        .card-body .row div {
            text-align: center;
        }

        .card-body img {
            width: 64px;
            height: auto;
            transition: transform 0.2s ease, opacity 0.2s ease;
            opacity: 0.85;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.5));
        }

        .card-body img:hover {
            transform: translateY(-4px);
            opacity: 1;
        }
    </style>
</head>
<body>

    <?php include_once "header.php"; ?>

    <div class="container">
        <div class="row">
            <div class="card">
                <div class="card-header">
                    Painel de Serviços e Zeladoria
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Abrir Chamado (Visível para todos) -->
                        <div>
                            <a href="abrir_chamado.php" title="Abrir Solicitação">
                                <img src="img/abrir_chamado.png" alt="Abrir Chamado">
                            </a>
                            <p style="margin-top: 10px; font-size: 0.85rem; color: #94a3b8;">Abrir Chamado</p>
                        </div>

                        <!-- Consultar Chamado (Visível para todos) -->
                        <div>
                            <a href="consultar_chamado.php" title="Consultar Chamados">
                                <img src="img/consultar_chamado.png" alt="Consultar Chamado">
                            </a>
                            <p style="margin-top: 10px; font-size: 0.85rem; color: #94a3b8;">Consultar Chamado</p>
                        </div>

                        <?php 
                            // Editar Chamado: Visível apenas para Administrador ou Tecnico
                            if (isset($_SESSION['perfil']) && ($_SESSION['perfil'] === 'Administrador' || $_SESSION['perfil'] === 'Tecnico')) { 
                        ?>
                        <div>
                            <a href="editar_chamado.php" title="Editar Chamado">
                                <img src="img/editar_chamado.png" alt="Editar Chamado">
                            </a>
                            <p style="margin-top: 10px; font-size: 0.85rem; color: #94a3b8;">Editar Chamado</p>
                        </div>
                        <?php 
                            } 
                        ?>

                        <?php 
                            if (isset($_SESSION['perfil']) && $_SESSION['perfil'] === 'Administrador') { 
                        ?>
                        <div>
                            <a href="autorizar_usuario.php" title="Autorizar Usuários">
                                <img src="img/autorizar_usuario.png" alt="Autorizar Usuários">
                            </a>
                            <p style="margin-top: 10px; font-size: 0.85rem; color: #94a3b8;">Autorizar Usuários</p>
                        </div>
                        <?php 
                            } 
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>