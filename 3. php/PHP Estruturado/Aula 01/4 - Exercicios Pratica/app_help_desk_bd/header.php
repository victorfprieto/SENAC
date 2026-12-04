<style>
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
        color: #f7f4ee;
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
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #9aa4b2;
        font-size: 0.9rem;
        font-weight: 300;
        margin: 0;
    }

    .meu-menu-nav .item-texto strong {
        color: #d9b673;
        font-weight: 500;
    }

    .meu-menu-link {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #9aa4b2;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 50px;
        background-color: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        white-space: nowrap;
    }

    .meu-menu-link:hover {
        color: #10151c;
        background: linear-gradient(135deg, #f5e4bc 0%, #d9b46f 100%);
        border-color: rgba(212, 175, 106, 0.35);
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(212, 175, 106, 0.2);
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        nav {
            flex-direction: column;
            gap: 16px;
            padding: 16px 20px;
            text-align: center;
        }

        .nav-brand-group {
            flex-direction: column;
            gap: 8px;
        }

        .meu-menu-nav {
            flex-direction: column;
            gap: 12px;
            width: 100%;
            align-items: center;
        }

        .meu-menu-nav .item-texto {
            margin-bottom: 4px;
        }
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