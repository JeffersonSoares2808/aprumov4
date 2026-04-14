<?php

declare(strict_types=1);

/**
 * Apprumo — Correção de Permissões v2.0
 *
 * INSTRUÇÃO DE USO:
 * Localize no projeto o arquivo de autorização (pode se chamar Auth.php,
 * AuthMiddleware.php, Permission.php ou similar) e substitua/adicione
 * as regras do método canSeller() abaixo.
 *
 * Se o projeto usa uma tabela role_permissions no banco,
 * execute o SQL da migration 001_apprumo_v2.sql em vez deste arquivo.
 */

namespace App\Security;

/**
 * Mapa de permissões por papel (role).
 *
 * Papéis existentes:
 *  - admin  : acesso total
 *  - vendor : dono do negócio (acesso ao painel vendor)
 *  - seller : vendedor/atendente vinculado ao vendor
 */
final class Permission
{
    /**
     * Permissões do papel "seller" (vendedor/atendente).
     *
     * CORREÇÃO: seller agora pode criar e editar clientes,
     * e tem acesso completo à agenda.
     */
    private const SELLER_PERMISSIONS = [
        // Agenda — acesso completo
        'agenda.view',
        'agenda.create',
        'agenda.edit',
        'agenda.cancel',

        // Clientes — CORRIGIDO: criar e editar habilitados
        'clients.view',
        'clients.create',   // ← NOVO
        'clients.edit',     // ← NOVO
        // clients.delete — mantido restrito ao vendor

        // Serviços — somente leitura
        'services.view',

        // Atendimentos
        'appointments.view',
        'appointments.create',
        'appointments.edit',
        'appointments.complete',

        // Retornos
        'returns.view',
        'returns.schedule',

        // Financeiro — somente leitura
        'finance.view',

        // Produtos — venda permitida, não cadastro
        'products.view',
        'products.sell',
    ];

    /**
     * Permissões do papel "vendor" (dono do negócio).
     */
    private const VENDOR_PERMISSIONS = [
        // Agenda
        'agenda.view', 'agenda.create', 'agenda.edit', 'agenda.cancel', 'agenda.settings',

        // Clientes
        'clients.view', 'clients.create', 'clients.edit', 'clients.delete',

        // Serviços
        'services.view', 'services.create', 'services.edit', 'services.delete',

        // Atendimentos
        'appointments.view', 'appointments.create', 'appointments.edit',
        'appointments.complete', 'appointments.cancel',

        // Retornos
        'returns.view', 'returns.schedule', 'returns.manage',

        // Financeiro
        'finance.view', 'finance.manage',

        // Produtos
        'products.view', 'products.create', 'products.edit', 'products.delete', 'products.sell',

        // Relatórios
        'reports.view',

        // Configurações
        'settings.view', 'settings.edit',

        // Equipe
        'team.view', 'team.manage',
    ];

    /**
     * Verifica se um usuário tem permissão para uma ação.
     *
     * @param array  $user       Array do usuário com chave 'role'
     * @param string $permission Permissão no formato 'resource.action'
     */
    public static function check(array $user, string $permission): bool
    {
        $role = $user['role'] ?? '';

        // Admin tem acesso total
        if ($role === 'admin') {
            return true;
        }

        if ($role === 'vendor') {
            return in_array($permission, self::VENDOR_PERMISSIONS, true);
        }

        if ($role === 'seller') {
            return in_array($permission, self::SELLER_PERMISSIONS, true);
        }

        return false;
    }

    /**
     * Lança exceção se o usuário não tem permissão.
     * Use nos controllers: Permission::require($session->user(), 'clients.create');
     */
    public static function require(array $user, string $permission): void
    {
        if (!self::check($user, $permission)) {
            http_response_code(403);
            // Redireciona para página de erro ou mostra mensagem
            $_SESSION['flash_error'] = 'Você não tem permissão para realizar esta ação.';
            header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/') . 'vendor/dashboard');
            exit;
        }
    }

    /**
     * Para uso em views: <?php if (Permission::can($user, 'clients.create')): ?>
     */
    public static function can(array $user, string $permission): bool
    {
        return self::check($user, $permission);
    }
}

// ── COMO INTEGRAR AO CLIENTCONTROLLER ────────────────────────
//
// No método store() / create() do ClientController, substitua:
//
//   ANTES:
//   if ($session->role() !== 'vendor') { /* erro 403 */ }
//
//   DEPOIS:
//   Permission::require($session->user(), 'clients.create');
//
// No método update() / edit():
//   Permission::require($session->user(), 'clients.edit');
//
// Na view de lista de clientes (clients/index.php):
//   <?php if (Permission::can($user, 'clients.create')): ?>
//       <a class="btn btn-secondary" href="<?= base_url('vendor/clients/new') ?>">+ Novo cliente</a>
//   <?php endif; ?>
//
// ────────────────────────────────────────────────────────────
