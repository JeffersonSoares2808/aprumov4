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

    .admin-container {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: var(--bg);
        color: var(--ink);
        line-height: 1.6;
        padding: 20px;
    }

    .admin-header {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: 24px 32px;
        margin-bottom: 32px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logo {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--brand) 0%, var(--brand-alt) 100%);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 20px;
    }

    .header-title h1 {
        font-size: 28px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 4px;
    }

    .header-title p {
        color: var(--ink-soft);
        font-size: 14px;
        font-weight: 500;
    }

    .btn-logout {
        background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
        color: white;
        padding: 12px 24px;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 14px;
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

    .main-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
    }

    .card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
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

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 8px 16px;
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
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .btn-primary {
        background: var(--brand);
        color: white;
    }

    .btn-secondary {
        background: var(--surface-soft);
        color: var(--ink);
    }

    .btn-danger {
        background: var(--danger);
        color: white;
    }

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

    @media (max-width: 768px) {
        .main-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .admin-header {
            flex-direction: column;
            gap: 20px;
            padding: 20px;
        }
    }
</style>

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
        <a href="/logout_fix.php" class="btn-logout" onclick="return confirmLogout(event)">
            <span class="material-icons">logout</span>
            Sair
        </a>
    </header>

    <!-- Stats Grid -->
    <div class="stats-grid">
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
    <div class="main-grid">
        <!-- Vendors Table -->
        <div class="card">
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
        <div class="card">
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
                            <textarea name="description" rows="3" class="form-input"><?= e($editing_plan['description'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" name="is_active" value="1" <?= !isset($editing_plan['is_active']) || (int) ($editing_plan['is_active'] ?? 0) ? 'checked' : '' ?>>
                                <span style="font-weight: 600;">Plano ativo</span>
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
</div>

<script>
    function confirmLogout(event) {
        if (confirm('Tem certeza que deseja sair do painel administrativo?')) {
            event.target.innerHTML = '<span class="material-icons" style="animation: spin 1s linear infinite;">refresh</span> Saindo...';
            return true;
        }
        event.preventDefault();
        return false;
    }

    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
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
