<?php
    require_once "valida_acesso.php";
?>

<html>
    <head>
        <meta charset="utf-8" />
        <title>Abrir Chamado - Memorialis</title>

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
                max-width: 500px;
            }

            .card {
                background-color: #1c212c;
                border: 1px solid #2b3342;
                border-radius: 12px;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.7);
                overflow: hidden;
                width: 100%;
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

            .card-body {
                padding: 28px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            label {
                display: block;
                margin-bottom: 6px;
                color: #e2e8f0;
                font-size: 0.9rem;
            }

            select, .form-control {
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

            select option {
                background-color: #1c212c;
                color: #f1f5f9;
            }

            .form-control:focus, select:focus {
                background-color: #1c212c;
                border-color: #d4af37;
                color: #ffffff;
            }

            .text-danger {
                background-color: rgba(239, 68, 68, 0.1);
                color: #f87171;
                font-size: 0.875rem;
                padding: 10px 14px;
                border-radius: 6px;
                margin-top: 10px;
                border: 1px solid rgba(239, 68, 68, 0.2);
                text-align: center;
            }

            .text-success {
                background-color: rgba(34, 197, 94, 0.1);
                color: #4ade80;
                font-size: 0.875rem;
                padding: 10px 14px;
                border-radius: 6px;
                margin-top: 10px;
                border: 1px solid rgba(34, 197, 94, 0.2);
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
                text-decoration: none;
            }

            .btn-info {
                background-color: #2b3342;
                color: #f1f5f9;
            }

            .btn-info:hover {
                background-color: #3b455c;
            }

            .btn-secondary {
                background-color: #323c50;
                color: #94a3b8;
            }

            .btn-secondary:hover {
                background-color: #3b455c;
                color: #f1f5f9;
            }

            .actions {
                display: flex;
                gap: 12px;
                margin-top: 20px;
            }
        </style>
    </head>

    <body>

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