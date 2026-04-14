<?php
$isDashboard = path_starts_with('/vendor/dashboard');
$shareUrl = base_url('p/' . ($vendor['slug'] ?? 'perfil'));
$pageTitle = $title ?? 'Painel';
$user = \App\Services\AuthService::user();
$canSwitchVendor = false;

if ($user && ($user['role'] ?? 'vendor') !== 'admin') {
    $canSwitchVendor = count(\App\Services\VendorService::listForUser((int) $user['id'])) > 1;
}

$daysToExpire = null;
$warningDays = (int) app_config('app.plan_expiry_warning_days', 7);

if (!empty($vendor['plan_expires_at']) && ($vendor['status'] ?? '') === 'active') {
    $daysToExpire = days_until((string) $vendor['plan_expires_at']);
}

$showPlanWarning = $daysToExpire !== null && $daysToExpire >= 0 && $daysToExpire <= $warningDays;
?>
<header class="topbar topbar--premium">
    <div class="topbar-main">
        <div class="topbar-brand topbar-brand--premium">
            <button class="back-button back-button--inline" type="button" data-back-button data-fallback-url="<?= e(page_back_url()) ?>" aria-label="Voltar para a tela anterior">
                <span aria-hidden="true">&larr;</span>
                <span class="back-button__label">Voltar</span>
            </button>

            <div class="brand-chip brand-chip--premium">
                <img class="brand-chip-image" src="<?= e(brand_logo_url()) ?>" alt="Apprumo" width="120" height="40" decoding="async">
            </div>

            <div class="topbar-copy">
                <strong><?= e($vendor['business_name'] ?? 'Apprumo') ?></strong>
                <div class="muted"><?= $isDashboard ? 'Painel principal' : e($pageTitle) ?></div>
            </div>
        </div>

        <button class="topbar-menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="vendor-menu-sheet">
            <span></span><span></span><span></span>
            <span class="sr-only">Abrir menu</span>
        </button>
    </div>

    <?php if (!empty($vendor['slug']) || $showPlanWarning): ?>
        <div class="topbar-meta-row">
            <?php if (!empty($vendor['slug'])): ?>
                <span class="soft-pill">Perfil: /<?= e($vendor['slug']) ?></span>
            <?php endif; ?>

            <?php if ($showPlanWarning): ?>
                <a class="soft-pill soft-pill--gold" href="<?= e(support_whatsapp_url('Olá! Quero renovar meu plano na Apprumo. Meu negócio é: ' . ($vendor['business_name'] ?? ''))) ?>">
                    Plano vence em <?= (int) $daysToExpire ?> dia(s)
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="topbar-mobile-panel" id="vendor-menu-sheet" data-menu-panel hidden>
        <button class="btn btn-light btn-block" type="button" data-copy-url="<?= e($shareUrl) ?>">Compartilhar perfil</button>
        <a class="btn btn-light btn-block" href="<?= e($shareUrl) ?>" target="_blank" rel="noopener">Ver perfil público</a>
        <?php if ($canSwitchVendor): ?>
            <a class="btn btn-light btn-block" href="<?= base_url('select-vendor') ?>">Trocar negócio</a>
        <?php endif; ?>
        <a class="btn btn-light btn-block" href="<?= base_url('vendor/settings') ?>">Configurações</a>
        <form method="post" action="<?= base_url('auth/logout') ?>">
            <?= csrf_field() ?>
            <button class="btn btn-secondary btn-block" type="submit">Sair</button>
        </form>
    </div>
</header>
