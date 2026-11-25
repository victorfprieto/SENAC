<style>
    nav {
        background-color: #1c212c;
        border-bottom: 1px solid #2b3342;
        padding: 12px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        box-sizing: border-box;
    }

    .nav-brand-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .nav-brand {
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    nav img {
        height: 38px;
        width: auto;
        display: block;
    }

    nav h1 {
        font-family: 'Cinzel', serif;
        font-size: 18px;
        letter-spacing: 1px;
        font-weight: 600;
        margin: 0;
        color: #d4af37;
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

    .meu-menu-nav .item-texto {
        color: #e2e8f0;
        font-size: 0.95rem;
        font-weight: 500;
        margin: 0;
    }

    .meu-menu-link {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 500;
        color: #94a3b8;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .meu-menu-link:hover {
        color: #d4af37;
        background-color: #2b3342;
        text-decoration: none;
    }
</style>

<nav>
    <div class="nav-brand-group">
        <a href="home.php" class="nav-brand">
            <img src="img/help-desk-logo.png" alt="Logo Cemitério">
        </a>
        <h1>Cemitério Memorial</h1>
    </div>

    <ul class="meu-menu-nav">
        <li class="item-texto">
            Bem-vindo, <strong><?php echo $_SESSION['nome'] ?? ''; ?></strong>
        </li>
        <li>
            <a href="logoff.php" class="meu-menu-link">Encerrar Sessão</a>
        </li>
    </ul>
</nav>