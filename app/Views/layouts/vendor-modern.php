<!doctype html>
<html lang="pt-BR">
<head>
    <?php partial('partials/head', ['title' => $title ?? 'Apprumo']); ?>
    <style>
        /* Modern Layout Styles */
        .app-layout--modern {
            display: flex;
            min-height: 100vh;
            min-height: 100dvh;
            background: var(--bg);
        }

        .sidebar {
            width: 280px;
            background: var(--brand);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
        }

        .sidebar-brand img {
            height: 32px;
            filter: brightness(0) invert(1);
        }

        .sidebar-brand-text {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 0;
            overflow-y: auto;
        }

        .sidebar-section {
            margin-bottom: 24px;
        }

        .sidebar-section-title {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0.7;
            padding: 0 24px;
            margin-bottom: 8px;
        }

        .sidebar-nav-item {
            display: block;
            padding: 12px 24px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar-nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar-nav-item.is-active {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .sidebar-nav-item.is-active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--brand-alt);
        }

        .sidebar-nav-icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 12px;
            vertical-align: middle;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid var(--line);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .topbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--ink);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--ink-soft);
            font-size: 0.9rem;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: var(--surface-soft);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .user-menu:hover {
            background: var(--line);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--brand);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: var(--ink);
            font-size: 0.9rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--ink-soft);
        }

        .page-content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }

        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: var(--brand);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            padding: 8px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.is-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .sidebar-overlay.is-open {
                display: block;
            }

            .topbar {
                padding: 16px 20px;
            }

            .topbar-left {
                gap: 16px;
            }

            .topbar-title {
                font-size: 1.2rem;
            }

            .page-content {
                padding: 20px;
            }

            .user-info {
                display: none;
            }
        }

        /* Enhanced animations */
        .sidebar-nav-item {
            transform: translateX(0);
            transition: all 0.2s ease;
        }

        .sidebar-nav-item:hover {
            transform: translateX(4px);
        }

        .topbar {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* Modern card styles */
        .card {
            background: white;
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        /* Modern button styles */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Loading states */
        .btn.is-loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .btn.is-loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="app-layout--modern">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="<?= base_url('vendor/dashboard') ?>" class="sidebar-brand">
                <img src="<?= asset('assets/img/logo.svg') ?>" alt="Apprumo">
                <span class="sidebar-brand-text">Apprumo</span>
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">
                <div class="sidebar-section-title">Principal</div>
                <a href="<?= base_url('vendor/dashboard') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/dashboard') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">dashboard</span>
                    Dashboard
                </a>
                <a href="<?= base_url('vendor/advanced-agenda') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/advanced-agenda') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">calendar_today</span>
                    Agenda Profissional
                </a>
                <a href="<?= base_url('vendor/agenda') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/agenda') && !path_starts_with('/vendor/advanced-agenda') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">event</span>
                    Agenda Clássica
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Gestão</div>
                <a href="<?= base_url('vendor/professionals') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/professionals') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">people</span>
                    Profissionais
                </a>
                <a href="<?= base_url('vendor/services') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/services') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">content_cut</span>
                    Serviços
                </a>
                <a href="<?= base_url('vendor/products') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/products') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">inventory_2</span>
                    Produtos
                </a>
                <a href="<?= base_url('vendor/clients') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/clients') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">people_alt</span>
                    Clientes
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Financeiro</div>
                <a href="<?= base_url('vendor/finance') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/finance') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">payments</span>
                    Financeiro
                </a>
                <a href="<?= base_url('vendor/reports') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/reports') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">analytics</span>
                    Relatórios
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Configurações</div>
                <a href="<?= base_url('vendor/settings') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/settings') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">settings</span>
                    Configurações
                </a>
                <a href="<?= base_url('vendor/menu') ?>" class="sidebar-nav-item <?= path_starts_with('/vendor/menu') ? 'is-active' : '' ?>">
                    <span class="sidebar-nav-icon">more_horiz</span>
                    Mais
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Menu">
                    <span>menu</span>
                </button>
                
                <div>
                    <h1 class="topbar-title"><?= e($title ?? 'Dashboard') ?></h1>
                    <div class="topbar-breadcrumb">
                        <span>Apprumo</span>
                        <span>/</span>
                        <span><?= e($vendor['business_name'] ?? 'Seu Negócio') ?></span>
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                <div class="user-menu">
                    <div class="user-avatar">
                        <?= strtoupper(substr($vendor['business_name'] ?? 'A', 0, 2)) ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= e($vendor['business_name'] ?? 'Apprumo') ?></div>
                        <div class="user-role">Profissional Autônomo</div>
                    </div>
                    <span>arrow_drop_down</span>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="page-content">
            <?php partial('partials/flash'); ?>
            <?= $content ?>
        </main>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <script src="<?= asset('assets/js/app.js') ?>"></script>
    <script>
        // Sidebar functionality
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.add('is-open');
            sidebarOverlay.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('is-open');
            sidebarOverlay.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        sidebarToggle?.addEventListener('click', openSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);

        // Close sidebar when clicking on nav items (mobile)
        const navItems = document.querySelectorAll('.sidebar-nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // Enhanced form interactions
        const forms = document.querySelectorAll('form[data-disable-on-submit]');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.classList.add('is-loading');
                    submitBtn.disabled = true;
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>
