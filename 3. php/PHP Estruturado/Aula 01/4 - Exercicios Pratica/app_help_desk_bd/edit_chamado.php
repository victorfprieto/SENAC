<?php
    require_once "valida_acesso.php";
    require_once "config.php";

    $id = intval($_GET['id'] ?? 0);
    $sql = "SELECT * FROM chamados WHERE id_chamado = {$id}";
    $res = $conexao->query($sql);
    
    if($res->num_rows === 0) {
        header("Location: editar_chamado.php");
        exit;
    }
    
    $row = $res->fetch_object();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <title>Editar Ordem de Serviço - Memorialis</title>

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

        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .card-abrir-chamado {
            width: 100%;
            max-width: 650px;
            margin: 0 auto;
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
            padding: 24px;
            border-bottom: 1px solid #2b3342;
        }

        .card-body {
            padding: 28px;
        }

        .form-group label {
            color: #cbd5e1;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .form-control {
            background-color: #14171f !important;
            border: 1px solid #323c50 !important;
            color: #f1f5f9 !important;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.95rem;
            height: auto !important;
        }

        .form-control:focus {
            border-color: #d4af37 !important;
            box-shadow: none;
        }

        .form-control:disabled {
            background-color: #0f1218 !important;
            color: #64748b !important;
            cursor: not-allowed;
        }

        select.form-control option {
            background-color: #1c212c;
            color: #f1f5f9;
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

        .btn-warning {
            background-color: #2b3342;
            color: #f1f5f9;
            border: 1px solid #323c50;
        }

        .btn-warning:hover {
            background-color: #3b455c;
            color: #d4af37;
            text-decoration: none;
        }

        .btn-info {
            background-color: #d4af37;
            color: #14171f;
            font-weight: 600;
        }

        .btn-info:hover {
            background-color: #f3d060;
            color: #14171f;
        }
    </style>
</head>

<body>

    <?php include_once "header.php"; ?>

    <div class="container">
        <div class="card-abrir-chamado">
            <div class="card">
                <div class="card-header">
                    Ordem de Serviço #<?php print $row->id_chamado; ?>
                </div>
                <div class="card-body">
                    <form action="conf_edit_chamado.php" method="POST">

                        <input name="id_chamado" type="hidden" value="<?php print $row->id_chamado; ?>" required>

                        <div class="form-group">
                            <label>Título</label>
                            <input name="titulo" type="text" class="form-control" value="<?php print $row->titulo; ?>" required autofocus>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Categoria</label>
                                <select name="categoria" class="form-control" required>
                                    <option value="<?php print $row->categoria; ?>" selected><?php print $row->categoria; ?></option>
                                    <option value="Zeladoria">Zeladoria</option>
                                    <option value="Manutenção">Manutenção</option>
                                    <option value="Sepultamento">Sepultamento</option>
                                    <option value="Outros">Outros</option>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Aberto" <?php if(($row->statuschamado ?? '') == 'Aberto') echo 'selected'; ?>>Aberto</option>
                                    <option value="Andamento" <?php if(($row->statuschamado ?? '') == 'Andamento') echo 'selected'; ?>>Em andamento</option>
                                    <option value="Finalizado" <?php if(($row->statuschamado ?? '') == 'Finalizado') echo 'selected'; ?>>Finalizado</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Descrição do Usuário</label>
                            <textarea name="descricao" class="form-control" rows="3" disabled><?php echo trim($row->descricao); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Descrição do Técnico</label>
                            <textarea name="descricaotecnico" class="form-control" rows="3" required><?php echo trim($row->descricaotecnico ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Valor</label>
                            <input name="valor" type="text" class="form-control" value="<?php print $row->valor ?? ''; ?>" required>
                        </div>

                        <div class="row mt-4">
                            <div class="col-6">
                                <a class="btn btn-warning" href="editar_chamado.php">Cancelar</a>
                            </div>

                            <div class="col-6">
                                <button class="btn btn-info" type="submit">Salvar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>