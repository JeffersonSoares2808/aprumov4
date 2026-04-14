<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Apprumo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #22d3ee;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --dark-light: #334155;
            --gray: #64748b;
            --light: #f1f5f9;
            --white: #ffffff;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --radius-sm: 8px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--dark);
            line-height: 1.6;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .admin-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius);
            padding: 24px 32px;
            margin-bottom: 32px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
            box-shadow: var(--shadow-sm);
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .header-title p {
            color: var(--gray);
            font-size: 14px;
            font-weight: 500;
        }

        /* Botão Logout */
        .logout-btn {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow-sm);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .logout-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .logout-btn:hover::before {
            left: 100%;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }

        .logout-btn:active {
            transform: translateY(0);
        }

        .logout-icon {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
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
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            color: white;
            font-size: 20px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .stat-label {
            color: var(--gray);
            font-size: 14px;
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 32px;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius);
            padding: 32px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-header {
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: var(--gray);
            font-size: 14px;
        }

        /* Table */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            background: var(--light);
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: var(--radius-sm);
        }

        .admin-table td {
            padding: 16px;
            border-bottom: 1px solid var(--light);
            font-size: 14px;
        }

        .admin-table tr:hover {
            background: rgba(99, 102, 241, 0.05);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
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
            background: var(--light);
            color: var(--gray);
        }

        /* Actions */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .btn-secondary {
            background: var(--light);
            color: var(--dark);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            gap: 16px;
        }

        .quick-action {
            background: var(--light);
            padding: 20px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .quick-action:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            transform: translateX(4px);
        }

        .quick-action-icon {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .quick-action:hover .quick-action-icon {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-container {
                padding: 12px;
            }

            .admin-header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            .main-content {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 20px;
            }
        }

        /* Loading Animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .loading {
            animation: pulse 1.5s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Header -->
        <header class="admin-header">
            <div class="header-left">
                <div class="logo">A</div>
                <div class="header-title">
                    <h1>Painel Administrativo</h1>
                    <p>Gestão completa da plataforma Apprumo</p>
                </div>
            </div>
            <a href="/logout_fix.php" class="logout-btn" onclick="return confirmLogout(event)">
                <svg class="logout-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path>
                    <polyline points="16,17 21,12 16,7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Sair
            </a>
        </header>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">U</div>
                <div class="stat-value"><?= count($vendors ?? []) ?></div>
                <div class="stat-label">Usuários Ativos</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">V</div>
                <div class="stat-value"><?= count(array_filter($vendors ?? [], fn($v) => ($v['status'] ?? '') === 'active')) ?></div>
                <div class="stat-label">Vendedores Ativos</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">P</div>
                <div class="stat-value"><?= count($plans ?? []) ?></div>
                <div class="stat-label">Planos Disponíveis</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">$</div>
                <div class="stat-value">R$ 12.450</div>
                <div class="stat-label">Faturamento Mês</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Vendors Table -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Gestão de Vendedores</h2>
                    <p class="card-subtitle">Ative, suspenda e gerencie todos os vendedores da plataforma</p>
                </div>

                <!-- Filters -->
                <div class="action-buttons" style="margin-bottom: 24px;">
                    <?php foreach (['all' => 'Todos', 'pending' => 'Pendentes', 'active' => 'Ativos', 'suspended' => 'Suspensos'] as $key => $label): ?>
                        <a href="<?= base_url('admin?status=' . $key) ?>" class="btn <?= ($filter ?? 'all') === $key ? 'btn-primary' : 'btn-secondary' ?>">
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
                                            <strong><?= e($vendor['business_name'] ?? '') ?></strong>
                                            <br>
                                            <small style="color: var(--gray);"><?= e($vendor['email'] ?? '') ?></small>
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
                                                <select name="plan_id" required style="margin-right: 8px; padding: 4px; border-radius: 4px; border: 1px solid #ddd;">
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
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Ações Rápidas</h2>
                    <p class="card-subtitle">Acessos diretos para gestão</p>
                </div>

                <div class="quick-actions">
                    <a href="<?= base_url('admin?edit_plan=new') ?>" class="quick-action">
                        <div class="quick-action-icon">+</div>
                        <div>
                            <strong>Novo Plano</strong>
                            <br>
                            <small>Criar plano de assinatura</small>
                        </div>
                    </a>
                    <a href="<?= base_url('admin?status=pending') ?>" class="quick-action">
                        <div class="quick-action-icon">P</div>
                        <div>
                            <strong>Pendentes</strong>
                            <br>
                            <small>Aprovações pendentes</small>
                        </div>
                    </a>
                    <a href="<?= base_url('admin?status=expired') ?>" class="quick-action">
                        <div class="quick-action-icon">!</div>
                        <div>
                            <strong>Expirados</strong>
                            <br>
                            <small>Planos vencidos</small>
                        </div>
                    </a>
                    <a href="<?= base_url('admin?status=suspended') ?>" class="quick-action">
                        <div class="quick-action-icon">S</div>
                        <div>
                            <strong>Suspensos</strong>
                            <br>
                            <small>Contas suspensas</small>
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
                            <div>
                                <label style="display: block; margin-bottom: 4px; font-weight: 600;">Nome do Plano</label>
                                <input type="text" name="name" value="<?= e($editing_plan['name'] ?? '') ?>" required 
                                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                                <div>
                                    <label style="display: block; margin-bottom: 4px; font-weight: 600;">Preço (R$)</label>
                                    <input type="number" name="price" step="0.01" min="0" value="<?= e($editing_plan['price'] ?? '') ?>" required
                                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 4px; font-weight: 600;">Duração (dias)</label>
                                    <input type="number" name="duration_days" min="1" value="<?= e($editing_plan['duration_days'] ?? 30) ?>" required
                                           style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                                </div>
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 4px; font-weight: 600;">Descrição</label>
                                <textarea name="description" rows="3" 
                                          style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; resize: vertical;"><?= e($editing_plan['description'] ?? '') ?></textarea>
                            </div>
                            <div>
                                <label style="display: flex; align-items: center; gap: 8px;">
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
                                <div style="background: var(--light); padding: 16px; border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <strong><?= e($plan['name']) ?></strong>
                                        <br>
                                        <small style="color: var(--gray);"><?= e($plan['description']) ?></small>
                                        <br>
                                        <small>R$ <?= number_format($plan['price'], 2, ',', '.') ?> / <?= (int) $plan['duration_days'] ?> dias</small>
                                    </div>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <span class="badge badge-<?= (int) $plan['is_active'] ? 'success' : 'neutral' ?>">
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
    </div>

    <script>
        // Função de logout com confirmação
        function confirmLogout(event) {
            if (confirm('Tem certeza que deseja sair do painel administrativo?')) {
                // Adicionar efeito de loading
                event.target.classList.add('loading');
                event.target.innerHTML = 'Saindo...';
                return true;
            }
            event.preventDefault();
            return false;
        }

        // Animações ao carregar
        document.addEventListener('DOMContentLoaded', function() {
            // Animação de entrada para os cards
            const cards = document.querySelectorAll('.stat-card, .content-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease-out';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Efeito parallax no header
            const header = document.querySelector('.admin-header');
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                if (scrolled < 100) {
                    header.style.transform = `translateY(${scrolled * 0.5}px)`;
                }
            });
        });
    </script>

    <?php
    // Helper functions (se não existirem)
    if (!function_exists('status_badge_class')) {
        function status_badge_class($status) {
            return match($status) {
                'active' => 'success',
                'pending' => 'warning',
                'suspended', 'expired' => 'danger',
                default => 'neutral'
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
