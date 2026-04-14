<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AdminService;
use App\Services\AuthService;
use App\Services\VendorService;
use RuntimeException;

final class AdminModernController extends Controller
{
    public function index(Request $request): void
    {
        AuthService::requireAdmin();

        $filter = (string) $request->query('status', 'all');
        $plans = VendorService::listPlans();
        $vendors = VendorService::listAll($filter);
        $editPlanId = (int) $request->query('edit_plan', 0);
        $editingPlan = null;

        foreach ($plans as $plan) {
            if ((int) $plan['id'] === $editPlanId) {
                $editingPlan = $plan;
                break;
            }
        }

        // Renderizar com a nova view moderna
        $this->renderModern('admin/index_modern', [
            'title' => 'Painel Admin',
            'filter' => $filter,
            'vendors' => $vendors,
            'plans' => $plans,
            'editing_plan' => $editingPlan,
        ]);
    }

    public function activateVendor(Request $request, string $vendorId): void
    {
        $this->validateCsrf($request);
        AuthService::requireAdmin();

        try {
            AdminService::activateVendor((int) $vendorId, (int) $request->input('plan_id'));
            $this->flashSuccess('Vendor ativado com plano e vencimento configurados.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }

        $this->redirect('/admin/modern?status=' . urlencode((string) $request->input('current_filter', 'all')));
    }

    public function renewVendor(Request $request, string $vendorId): void
    {
        $this->validateCsrf($request);
        AuthService::requireAdmin();

        try {
            AdminService::renewVendor((int) $vendorId, (int) $request->input('plan_id'));
            $this->flashSuccess('Plano renovado com sucesso.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }

        $this->redirect('/admin/modern?status=' . urlencode((string) $request->input('current_filter', 'all')));
    }

    public function suspendVendor(Request $request, string $vendorId): void
    {
        $this->validateCsrf($request);
        AuthService::requireAdmin();

        AdminService::suspendVendor((int) $vendorId);
        $this->flashSuccess('Vendor suspenso com sucesso.');
        $this->redirect('/admin/modern?status=' . urlencode((string) $request->input('current_filter', 'all')));
    }

    public function reactivateVendor(Request $request, string $vendorId): void
    {
        $this->validateCsrf($request);
        AuthService::requireAdmin();

        try {
            AdminService::reactivateVendor((int) $vendorId, (int) $request->input('plan_id'));
            $this->flashSuccess('Vendor reativado.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }

        $this->redirect('/admin/modern?status=' . urlencode((string) $request->input('current_filter', 'all')));
    }

    public function savePlan(Request $request): void
    {
        $this->validateCsrf($request);
        AuthService::requireAdmin();

        try {
            AdminService::savePlan($request->input());
            $this->flashSuccess('Plano salvo com sucesso.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }

        $this->redirect('/admin/modern');
    }

    public function deletePlan(Request $request, string $planId): void
    {
        $this->validateCsrf($request);
        AuthService::requireAdmin();

        AdminService::deletePlan((int) $planId);
        $this->flashSuccess('Plano excluído.');
        $this->redirect('/admin/modern');
    }

    /**
     * Renderiza a view moderna sem layout tradicional
     */
    private function renderModern(string $view, array $data = []): void
    {
        // Iniciar buffer de saída
        ob_start();
        
        // Extrair dados para a view
        extract($data);
        
        // Incluir a view
        include __DIR__ . '/../Views/' . $view . '.php';
        
        // Capturar conteúdo
        $content = ob_get_clean();
        
        // Enviar para o browser
        echo $content;
        exit;
    }
}
