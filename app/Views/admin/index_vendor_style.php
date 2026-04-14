<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Apprumo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        :root {
            --brand: #2563eb;
            --brand-alt: #3b82f6;
            --bg: #f8fafc;
            --surface: #ffffff;
            --surface-soft: #f1f5f9;
            --line: #e2e8f0;
            --ink: #0f172a;
            --ink-soft: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.6;
        }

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
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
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

        .sidebar-brand .logo {
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.2);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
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
            display: flex;
            align-items: center;
            padding: 12px 24px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar-nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(4px);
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
            font-size: 20px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--brand) 0%, var(--brand-alt) 100%);
        }

        .stat-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand-alt) 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            color: white;
            font-size: 20px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 4px;
        }

        .stat-label {
            color: var(--ink-soft);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Cards */
        .card {
            background: var(--surface);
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

        .card-header {
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: var(--ink-soft);
            font-size: 0.9rem;
        }

        /* Table */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            background: var(--surface-soft);
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--ink);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--line);
        }

        .admin-table td {
            padding: 16px;
            border-bottom: 1px solid var(--line);
            font-size: 0.9rem;
        }

        .admin-table tr:hover {
            background: var(--surface-soft);
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .badge-neutral {
            background: var(--surface-soft);
            color: var(--ink-soft);
        }

        /* Buttons */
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
            font-size: 0.9rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: var(--brand);
            color: white;
        }

        .btn-primary:hover {
            background: var(--brand-alt);
        }

        .btn-secondary {
            background: var(--surface-soft);
            color: var(--ink);
        }

        .btn-secondary:hover {
            background: var(--line);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-logout {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
            padding: 8px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            border: none;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        /* Action buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            padding: 8px 16px;
            font-size: 0.8rem;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            gap: 16px;
        }

        .quick-action {
            background: var(--surface-soft);
            padding: 20px;
            border-radius: var(--radius-md);
            text-decoration: none;
            color: var(--ink);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .quick-action:hover {
            background: var(--brand);
            color: white;
            transform: translateX(4px);
        }

        .quick-action-icon {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--brand);
        }

        .quick-action:hover .quick-action-icon {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* Forms */
        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 4px;
            font-weight: 600;
            color: var(--ink);
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            background: white;
            cursor: pointer;
        }

        .form-textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            resize: vertical;
            min-height: 80px;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }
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

        /* Fade in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="app-layout--modern">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="<?= base_url('admin') ?>" class="sidebar-brand">
                <div class="logo">A</div>
                <span class="sidebar-brand-text">Apprumo Admin</span>
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">
                <div class="sidebar-section-title">Principal</div>
                <a href="<?= base_url('admin') ?>" class="sidebar-nav-item is-active">
                    <span class="sidebar-nav-icon material-icons">dashboard</span>
                    Dashboard
                </a>
                <a href="<?= base_url('admin/vendors') ?>" class="sidebar-nav-item">
                    <span class="sidebar-nav-icon material-icons">people</span>
                    Vendedores
                </a>
                <a href="<?= base_url('admin/plans') ?>" class="sidebar-nav-item">
                    <span class="sidebar-nav-icon material-icons">payments</span>
                    Planos
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Gestão</div>
                <a href="<?= base_url('admin/reports') ?>" class="sidebar-nav-item">
                    <span class="sidebar-nav-icon material-icons">analytics</span>
                    Relatórios
                </a>
                <a href="<?= base_url('admin/settings') ?>" class="sidebar-nav-item">
                    <span class="sidebar-nav-icon material-icons">settings</span>
                    Configurações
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
                    <span class="material-icons">menu</span>
                </button>
                
                <div>
                    <h1 class="topbar-title">Painel Administrativo</h1>
                    <div class="topbar-breadcrumb">
                        <span>Apprumo</span>
                        <span>/</span>
                        <span>Administração</span>
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                <a href="/logout_fix.php" class="btn-logout" onclick="return confirmLogout(event)">
                    <span class="material-icons">logout</span>
                    Sair
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="page-content">
            <!-- Stats Grid -->
            <div class="stats-grid fade-in">
                <div class="stat-card">
                    <div class="stat-icon">
                        <span class="material-icons">people</span>
                    </div>
                    <div class="stat-value"><?= count($vendors ?? []) ?></div>
                    <div class="stat-label">Usuários Ativos</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <span class="material-icons">store</span>
                    </div>
                    <div class="stat-value"><?= count(array_filter($vendors ?? [], fn($v) => ($v['status'] ?? '') === 'active')) ?></div>
                    <div class="stat-label">Vendedores Ativos</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <span class="material-icons">payments</span>
                    </div>
                    <div class="stat-value"><?= count($plans ?? []) ?></div>
                    <div class="stat-label">Planos Disponíveis</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <span class="material-icons">attach_money</span>
                    </div>
                    <div class="stat-value">R$ 12.450</div>
                    <div class="stat-label">Faturamento Mês</div>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
                <!-- Vendors Table -->
                <div class="card fade-in">
                    <div class="card-header">
                        <h2 class="card-title">Gestão de Vendedores</h2>
                        <p class="card-subtitle">Ative, suspenda e gerencie todos os vendedores da plataforma</p>
                    </div>

                    <!-- Filters -->
                    <div class="action-buttons" style="margin-bottom: 24px;">
                        <?php foreach (['all' => 'Todos', 'pending' => 'Pendentes', 'active' => 'Ativos', 'suspended' => 'Suspensos'] as $key => $label): ?>
                            <a href="<?= base_url('admin?status=' . $key) ?>" 
                               class="btn <?= ($filter ?? 'all') === $key ? 'btn-primary' : 'btn-secondary' ?>">
                                <?= e($label) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Table -->
                    <div style="overflow-x: auto;">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>VENDEDOR</th>
                                    <th>STATUS</th>
                                    <th>PLANO</th>
                                    <th>EXPIRA</th>
                                    <th>AÇÕES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($vendors ?? []) as $vendor): ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <div style="font-weight: 600; color: var(--ink);"><?= e($vendor['business_name'] ?? '') ?></div>
                                                <div style="font-size: 0.8rem; color: var(--ink-soft);"><?= e($vendor['email'] ?? '') ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= status_badge_class($vendor['status'] ?? '') ?>">
                                                <?= e(status_label($vendor['status'] ?? '')) ?>
                                            </span>
                                        </td>
                                        <td><?= e($vendor['plan_name'] ?? 'Sem plano') ?></td>
                                        <td><?= format_date($vendor['plan_expires_at'] ?? null) ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <form method="post" action="<?= base_url('admin/vendors/' . $vendor['id'] . '/activate') ?>" style="display: inline;">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="current_filter" value="<?= e($filter ?? 'all') ?>">
                                                    <select name="plan_id" required class="form-select" style="margin-right: 8px;">
                                                        <option value="">Plano</option>
                                                        <?php foreach ($plans ?? [] as $plan): ?>
                                                            <option value="<?= (int) $plan['id'] ?>"><?= e($plan['name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary">Ativar</button>
                                                </form>
                                                <?php if (($vendor['status'] ?? '') === 'active'): ?>
                                                    <form method="post" action="<?= base_url('admin/vendors/' . $vendor['id'] . '/suspend') ?>" style="display: inline;">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="current_filter" value="<?= e($filter ?? 'all') ?>">
                                                        <button type="submit" class="btn btn-danger">Suspender</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card fade-in">
                    <div class="card-header">
                        <h2 class="card-title">Ações Rápidas</h2>
                        <p class="card-subtitle">Acessos diretos para gestão</p>
                    </div>

                    <div class="quick-actions">
                        <a href="<?= base_url('admin?edit_plan=new') ?>" class="quick-action">
                            <div class="quick-action-icon">
                                <span class="material-icons">add</span>
                            </div>
                            <div>
                                <div style="font-weight: 600;">Novo Plano</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">Criar plano de assinatura</div>
                            </div>
                        </a>

                        <a href="<?= base_url('admin?status=pending') ?>" class="quick-action">
                            <div class="quick-action-icon">
                                <span class="material-icons">pending</span>
                            </div>
                            <div>
                                <div style="font-weight: 600;">Pendentes</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">Aprovações pendentes</div>
                            </div>
                        </a>

                        <a href="<?= base_url('admin?status=expired') ?>" class="quick-action">
                            <div class="quick-action-icon">
                                <span class="material-icons">warning</span>
                            </div>
                            <div>
                                <div style="font-weight: 600;">Expirados</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">Planos vencidos</div>
                            </div>
                        </a>

                        <a href="<?= base_url('admin?status=suspended') ?>" class="quick-action">
                            <div class="quick-action-icon">
                                <span class="material-icons">block</span>
                            </div>
                            <div>
                                <div style="font-weight: 600;">Suspensos</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">Contas suspensas</div>
                            </div>
                        </a>
                    </div>

                    <!-- Plan Management -->
                    <div style="margin-top: 32px;">
                        <div class="card-header">
                            <h3 class="card-title">Gestão de Planos</h3>
                            <p class="card-subtitle">Criar e gerenciar planos de assinatura</p>
                        </div>

                        <form method="post" action="<?= base_url('admin/plans') ?>" style="margin-bottom: 24px;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) ($editing_plan['id'] ?? 0) ?>">
                            <div style="display: grid; gap: 16px;">
                                <div class="form-group">
                                    <label class="form-label">Nome do Plano</label>
                                    <input type="text" name="name" value="<?= e($editing_plan['name'] ?? '') ?>" required class="form-input">
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                    <div class="form-group">
                                        <label class="form-label">Preço (R$)</label>
                                        <input type="number" name="price" step="0.01" min="0" value="<?= e($editing_plan['price'] ?? '') ?>" required class="form-input">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Duração (dias)</label>
                                        <input type="number" name="duration_days" min="1" value="<?= e($editing_plan['duration_days'] ?? 30) ?>" required class="form-input">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Descrição</label>
                                    <textarea name="description" rows="3" class="form-textarea"><?= e($editing_plan['description'] ?? '') ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-checkbox">
                                        <input type="checkbox" name="is_active" value="1" <?= !isset($editing_plan['is_active']) || (int) ($editing_plan['is_active'] ?? 0) ? 'checked' : '' ?>>
                                        <span>Plano ativo</span>
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">
                                    <?= $editing_plan ? 'Atualizar Plano' : 'Criar Plano' ?>
                                </button>
                            </div>
                        </form>

                        <!-- Existing Plans -->
                        <div>
                            <h4 style="margin-bottom: 16px; font-weight: 600;">Planos Existentes</h4>
                            <div style="display: grid; gap: 12px;">
                                <?php foreach ($plans ?? [] as $plan): ?>
                                    <div style="background: var(--surface-soft); padding: 16px; border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <div style="font-weight: 600; color: var(--ink);"><?= e($plan['name']) ?></div>
                                            <div style="font-size: 0.8rem; color: var(--ink-soft);"><?= e($plan['description']) ?></div>
                                            <div style="font-size: 0.8rem; color: var(--ink-soft);">R$ <?= number_format($plan['price'], 2, ',', '.') ?> / <?= (int) $plan['duration_days'] ?> dias</div>
                                        </div>
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                            <span class="badge badge-<?= (int) $plan['is_active'] ? 'badge-success' : 'badge-neutral' ?>">
                                                <?= (int) $plan['is_active'] ? 'Ativo' : 'Inativo' ?>
                                            </span>
                                            <a href="<?= base_url('admin?edit_plan=' . $plan['id']) ?>" class="btn btn-secondary">Editar</a>
                                            <form method="post" action="<?= base_url('admin/plans/' . $plan['id'] . '/delete') ?>" style="display: inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Excluir este plano?')">Excluir</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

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

        // Logout confirmation
        function confirmLogout(event) {
            if (confirm('Tem certeza que deseja sair do painel administrativo?')) {
                event.target.innerHTML = '<span class="material-icons" style="animation: spin 1s linear infinite;">refresh</span> Saindo...';
                return true;
            }
            event.preventDefault();
            return false;
        }

        // Add spin animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);

        // Fade in animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.fade-in');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                }, index * 100);
            });
        });
    </script>

    <?php
    // Helper functions
    if (!function_exists('status_badge_class')) {
        function status_badge_class($status) {
            return match($status) {
                'active' => 'badge-success',
                'pending' => 'badge-warning',
                'suspended', 'expired' => 'badge-danger',
                default => 'badge-neutral'
            };
        }
    }

    if (!function_exists('status_label')) {
        function status_label($status) {
            return match($status) {
                'active' => 'Ativo',
                'pending' => 'Pendente',
                'suspended' => 'Suspenso',
                'expired' => 'Expirado',
                default => 'Desconhecido'
            };
        }
    }

    if (!function_exists('format_date')) {
        function format_date($date) {
            if (!$date) return '-';
            return date('d/m/Y', strtotime($date));
        }
    }

    if (!function_exists('base_url')) {
        function base_url($path = '') {
            return '/' . ltrim($path, '/');
        }
    }

    if (!function_exists('e')) {
        function e($string) {
            return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
        }
    }

    if (!function_exists('csrf_field')) {
        function csrf_field() {
            if (!isset($_SESSION['_csrf_token'])) {
                $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
            }
            return '<input type="hidden" name="_token" value="' . $_SESSION['_csrf_token'] . '">';
        }
    }
    ?>
</body>
</html>
