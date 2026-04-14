<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Apprumo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .table-row:hover {
            background: rgba(99, 102, 241, 0.05);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Header -->
        <header class="glass-card rounded-xl shadow-xl p-6 mb-8 fade-in">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        A
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Painel Administrativo</h1>
                        <p class="text-gray-600 text-sm">Gestão completa da plataforma Apprumo</p>
                    </div>
                </div>
                <a href="/logout_fix.php" class="btn-logout text-white px-6 py-3 rounded-lg font-semibold flex items-center space-x-2 shadow-lg" onclick="return confirmLogout(event)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Sair</span>
                </a>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card glass-card rounded-xl p-6 fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-gray-800"><?= count($vendors ?? []) ?></div>
                </div>
                <div class="text-gray-600 font-medium">Usuários Ativos</div>
            </div>

            <div class="stat-card glass-card rounded-xl p-6 fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-emerald-600 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-gray-800"><?= count(array_filter($vendors ?? [], fn($v) => ($v['status'] ?? '') === 'active')) ?></div>
                </div>
                <div class="text-gray-600 font-medium">Vendedores Ativos</div>
            </div>

            <div class="stat-card glass-card rounded-xl p-6 fade-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-600 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-gray-800"><?= count($plans ?? []) ?></div>
                </div>
                <div class="text-gray-600 font-medium">Planos Disponíveis</div>
            </div>

            <div class="stat-card glass-card rounded-xl p-6 fade-in" style="animation-delay: 0.4s">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-600 rounded-lg flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-gray-800">R$ 12.450</div>
                </div>
                <div class="text-gray-600 font-medium">Faturamento Mês</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Vendors Table -->
            <div class="lg:col-span-2 glass-card rounded-xl p-6 fade-in" style="animation-delay: 0.5s">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Gestão de Vendedores</h2>
                    <p class="text-gray-600 text-sm">Ative, suspenda e gerencie todos os vendedores da plataforma</p>
                </div>

                <!-- Filters -->
                <div class="flex flex-wrap gap-2 mb-6">
                    <?php foreach (['all' => 'Todos', 'pending' => 'Pendentes', 'active' => 'Ativos', 'suspended' => 'Suspensos'] as $key => $label): ?>
                        <a href="<?= base_url('admin?status=' . $key) ?>" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all <?= ($filter ?? 'all') === $key ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm uppercase">VENDEDOR</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm uppercase">STATUS</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm uppercase">PLANO</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm uppercase">EXPIRA</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm uppercase">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($vendors ?? []) as $vendor): ?>
                                <tr class="table-row border-b border-gray-100">
                                    <td class="py-4 px-4">
                                        <div>
                                            <div class="font-semibold text-gray-800"><?= e($vendor['business_name'] ?? '') ?></div>
                                            <div class="text-sm text-gray-600"><?= e($vendor['email'] ?? '') ?></div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?= status_badge_class($vendor['status'] ?? '') ?>">
                                            <?= e(status_label($vendor['status'] ?? '')) ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4"><?= e($vendor['plan_name'] ?? 'Sem plano') ?></td>
                                    <td class="py-4 px-4"><?= format_date($vendor['plan_expires_at'] ?? null) ?></td>
                                    <td class="py-4 px-4">
                                        <div class="flex flex-wrap gap-2">
                                            <form method="post" action="<?= base_url('admin/vendors/' . $vendor['id'] . '/activate') ?>" class="inline-flex">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="current_filter" value="<?= e($filter ?? 'all') ?>">
                                                <select name="plan_id" required class="px-3 py-1 border border-gray-300 rounded text-sm mr-2">
                                                    <option value="">Plano</option>
                                                    <?php foreach ($plans ?? [] as $plan): ?>
                                                        <option value="<?= (int) $plan['id'] ?>"><?= e($plan['name']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded text-sm font-medium hover:bg-indigo-700 transition-colors">
                                                    Ativar
                                                </button>
                                            </form>
                                            <?php if (($vendor['status'] ?? '') === 'active'): ?>
                                                <form method="post" action="<?= base_url('admin/vendors/' . $vendor['id'] . '/suspend') ?>" class="inline-flex">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="current_filter" value="<?= e($filter ?? 'all') ?>">
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-sm font-medium hover:bg-red-700 transition-colors">
                                                        Suspender
                                                    </button>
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
            <div class="glass-card rounded-xl p-6 fade-in" style="animation-delay: 0.6s">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Ações Rápidas</h2>
                    <p class="text-gray-600 text-sm">Acessos diretos para gestão</p>
                </div>

                <div class="space-y-3">
                    <a href="<?= base_url('admin?edit_plan=new') ?>" 
                       class="block p-4 bg-gray-50 rounded-lg hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:bg-indigo-500">
                                <span class="text-lg font-bold">+</span>
                            </div>
                            <div>
                                <div class="font-semibold">Novo Plano</div>
                                <div class="text-sm opacity-75">Criar plano de assinatura</div>
                            </div>
                        </div>
                    </a>

                    <a href="<?= base_url('admin?status=pending') ?>" 
                       class="block p-4 bg-gray-50 rounded-lg hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:bg-indigo-500">
                                <span class="text-lg font-bold">P</span>
                            </div>
                            <div>
                                <div class="font-semibold">Pendentes</div>
                                <div class="text-sm opacity-75">Aprovações pendentes</div>
                            </div>
                        </div>
                    </a>

                    <a href="<?= base_url('admin?status=expired') ?>" 
                       class="block p-4 bg-gray-50 rounded-lg hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:bg-indigo-500">
                                <span class="text-lg font-bold">!</span>
                            </div>
                            <div>
                                <div class="font-semibold">Expirados</div>
                                <div class="text-sm opacity-75">Planos vencidos</div>
                            </div>
                        </div>
                    </a>

                    <a href="<?= base_url('admin?status=suspended') ?>" 
                       class="block p-4 bg-gray-50 rounded-lg hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center group-hover:bg-indigo-500">
                                <span class="text-lg font-bold">S</span>
                            </div>
                            <div>
                                <div class="font-semibold">Suspensos</div>
                                <div class="text-sm opacity-75">Contas suspensas</div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Plan Management -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Gestão de Planos</h3>
                    
                    <form method="post" action="<?= base_url('admin/plans') ?>" class="mb-6">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) ($editing_plan['id'] ?? 0) ?>">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Plano</label>
                                <input type="text" name="name" value="<?= e($editing_plan['name'] ?? '')" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Preço (R$)</label>
                                    <input type="number" name="price" step="0.01" min="0" value="<?= e($editing_plan['price'] ?? '') ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Duração (dias)</label>
                                    <input type="number" name="duration_days" min="1" value="<?= e($editing_plan['duration_days'] ?? 30) ?>" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                                <textarea name="description" rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"><?= e($editing_plan['description'] ?? '') ?></textarea>
                            </div>
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" <?= !isset($editing_plan['is_active']) || (int) ($editing_plan['is_active'] ?? 0) ? 'checked' : '' ?> 
                                           class="mr-2">
                                    <span class="text-sm font-medium text-gray-700">Plano ativo</span>
                                </label>
                            </div>
                            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                                <?= $editing_plan ? 'Atualizar Plano' : 'Criar Plano' ?>
                            </button>
                        </div>
                    </form>

                    <!-- Existing Plans -->
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-3">Planos Existentes</h4>
                        <div class="space-y-2">
                            <?php foreach ($plans ?? [] as $plan): ?>
                                <div class="p-3 bg-gray-50 rounded-lg flex justify-between items-center">
                                    <div>
                                        <div class="font-semibold text-gray-800"><?= e($plan['name']) ?></div>
                                        <div class="text-sm text-gray-600"><?= e($plan['description']) ?></div>
                                        <div class="text-sm text-gray-500">R$ <?= number_format($plan['price'], 2, ',', '.') ?> / <?= (int) $plan['duration_days'] ?> dias</div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold <?= (int) $plan['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                            <?= (int) $plan['is_active'] ? 'Ativo' : 'Inativo' ?>
                                        </span>
                                        <a href="<?= base_url('admin?edit_plan=' . $plan['id']) ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-sm font-medium hover:bg-gray-300">
                                            Editar
                                        </a>
                                        <form method="post" action="<?= base_url('admin/plans/' . $plan['id'] . '/delete') ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm font-medium hover:bg-red-200" onclick="return confirm('Excluir este plano?')">
                                                Excluir
                                            </button>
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
                event.target.innerHTML = '<span class="inline-flex items-center"><svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V8a8 8 0 01-8 8z"></path></svg>Saindo...</span>';
                return true;
            }
            event.preventDefault();
            return false;
        }

        // Adicionar animações de entrada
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
                'active' => 'bg-green-100 text-green-800',
                'pending' => 'bg-yellow-100 text-yellow-800',
                'suspended', 'expired' => 'bg-red-100 text-red-800',
                default => 'bg-gray-100 text-gray-800'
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
