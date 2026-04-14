<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AdvancedAgendaService;
use App\Services\AppointmentService;
use App\Services\AuthService;
use App\Services\ProfessionalService;
use App\Services\VendorService;
use RuntimeException;

final class AdvancedAgendaController extends Controller
{
    public function index(Request $request): void
    {
        $vendor = AuthService::requireActiveVendor();
        $view = (string) $request->query('view', 'week');
        $startDate = (string) $request->query('date', date('Y-m-d'));
        
        // Validate view
        if (!in_array($view, ['day', 'week', 'month'], true)) {
            $view = 'week';
        }
        
        // Get professionals for this vendor
        $professionals = ProfessionalService::listByVendor((int) $vendor['id']);
        
        // Get calendar data
        $calendarData = AdvancedAgendaService::getCalendarData((int) $vendor['id'], $view, $startDate);
        
        // Get services for appointment creation
        $services = VendorService::services((int) $vendor['id']);
        
        $this->render('vendor/advanced-agenda', [
            'title' => 'Agenda Profissional',
            'vendor' => $vendor,
            'view' => $view,
            'start_date' => $startDate,
            'calendar_data' => $calendarData,
            'professionals' => $professionals,
            'services' => $services,
        ], 'vendor');
    }

    public function createAppointment(Request $request): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        $view = (string) $request->input('view', 'week');
        $startDate = (string) $request->input('date', date('Y-m-d'));
        
        try {
            AdvancedAgendaService::createAppointmentWithProfessional((int) $vendor['id'], $request->input());
            $this->flashSuccess('Agendamento criado com sucesso.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $redirectUrl = '/vendor/advanced-agenda?view=' . urlencode($view) . '&date=' . urlencode($startDate);
        $this->redirect($redirectUrl);
    }

    public function updateAppointmentStatus(Request $request, string $appointmentId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        $view = (string) $request->input('view', 'week');
        $startDate = (string) $request->input('date', date('Y-m-d'));
        
        try {
            AppointmentService::updateStatus((int) $vendor['id'], (int) $appointmentId, (string) $request->input('status', 'confirmed'));
            $this->flashSuccess('Status atualizado.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $redirectUrl = '/vendor/advanced-agenda?view=' . urlencode($view) . '&date=' . urlencode($startDate);
        $this->redirect($redirectUrl);
    }

    public function deleteAppointment(Request $request, string $appointmentId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        $view = (string) $request->input('view', 'week');
        $startDate = (string) $request->input('date', date('Y-m-d'));
        
        AppointmentService::delete((int) $vendor['id'], (int) $appointmentId);
        $this->flashSuccess('Agendamento excluído.');
        
        $redirectUrl = '/vendor/advanced-agenda?view=' . urlencode($view) . '&date=' . urlencode($startDate);
        $this->redirect($redirectUrl);
    }

    public function professionals(Request $request): void
    {
        $vendor = AuthService::requireActiveVendor();
        
        $this->render('vendor/professionals', [
            'title' => 'Profissionais',
            'vendor' => $vendor,
            'professionals' => ProfessionalService::listByVendor((int) $vendor['id']),
        ], 'vendor');
    }

    public function storeProfessional(Request $request): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        try {
            ProfessionalService::create((int) $vendor['id'], $request->input());
            $this->flashSuccess('Profissional adicionado com sucesso.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $this->redirect('/vendor/professionals');
    }

    public function updateProfessional(Request $request, string $professionalId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        try {
            ProfessionalService::update((int) $vendor['id'], (int) $professionalId, $request->input());
            $this->flashSuccess('Profissional atualizado.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $this->redirect('/vendor/professionals');
    }

    public function toggleProfessional(Request $request, string $professionalId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        ProfessionalService::toggle((int) $vendor['id'], (int) $professionalId);
        $this->flashSuccess('Status do profissional atualizado.');
        
        $this->redirect('/vendor/professionals');
    }

    public function deleteProfessional(Request $request, string $professionalId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        try {
            ProfessionalService::delete((int) $vendor['id'], (int) $professionalId);
            $this->flashSuccess('Profissional excluído.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $this->redirect('/vendor/professionals');
    }

    public function professionalAvailability(Request $request, string $professionalId): void
    {
        $vendor = AuthService::requireActiveVendor();
        $professional = ProfessionalService::findById((int) $vendor['id'], (int) $professionalId);
        
        if (!$professional) {
            $this->flashError('Profissional não encontrado.');
            $this->redirect('/vendor/professionals');
            return;
        }
        
        $this->render('vendor/professional-availability', [
            'title' => 'Disponibilidade - ' . $professional['name'],
            'vendor' => $vendor,
            'professional' => $professional,
            'availability' => ProfessionalService::getAvailability((int) $professionalId),
        ], 'vendor');
    }

    public function updateProfessionalAvailability(Request $request, string $professionalId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        try {
            $availabilityData = $request->input('availability', []);
            ProfessionalService::updateAvailability((int) $vendor['id'], (int) $professionalId, $availabilityData);
            $this->flashSuccess('Disponibilidade atualizada.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $this->redirect('/vendor/professionals/' . $professionalId . '/availability');
    }

    public function professionalExceptions(Request $request, string $professionalId): void
    {
        $vendor = AuthService::requireActiveVendor();
        $professional = ProfessionalService::findById((int) $vendor['id'], (int) $professionalId);
        
        if (!$professional) {
            $this->flashError('Profissional não encontrado.');
            $this->redirect('/vendor/professionals');
            return;
        }
        
        $startDate = (string) $request->query('start_date', date('Y-m-01'));
        $endDate = (string) $request->query('end_date', date('Y-m-t'));
        
        $this->render('vendor/professional-exceptions', [
            'title' => 'Exceções - ' . $professional['name'],
            'vendor' => $vendor,
            'professional' => $professional,
            'exceptions' => ProfessionalService::getExceptions((int) $professionalId, $startDate, $endDate),
            'start_date' => $startDate,
            'end_date' => $endDate,
        ], 'vendor');
    }

    public function addProfessionalException(Request $request, string $professionalId): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        try {
            ProfessionalService::addException((int) $vendor['id'], (int) $professionalId, $request->input());
            $this->flashSuccess('Exceção adicionada.');
        } catch (RuntimeException $exception) {
            $this->flashError($exception->getMessage());
        }
        
        $this->redirect('/vendor/professionals/' . $professionalId . '/exceptions');
    }

    public function deleteProfessionalException(Request $request, string $professionalId, string $date): void
    {
        $this->validateCsrf($request);
        $vendor = AuthService::requireActiveVendor();
        
        ProfessionalService::deleteException((int) $vendor['id'], (int) $professionalId, $date);
        $this->flashSuccess('Exceção removida.');
        
        $this->redirect('/vendor/professionals/' . $professionalId . '/exceptions');
    }

    public function getAvailableSlots(Request $request): void
    {
        // This will be used for AJAX requests to get available slots
        $vendor = AuthService::requireActiveVendor();
        $professionalId = (int) $request->query('professional_id', 0);
        $date = (string) $request->query('date', date('Y-m-d'));
        
        if ($professionalId === 0) {
            $this->json(['error' => 'Professional ID is required'], 400);
            return;
        }
        
        $professional = ProfessionalService::findById((int) $vendor['id'], $professionalId);
        if (!$professional) {
            $this->json(['error' => 'Professional not found'], 404);
            return;
        }
        
        $slots = AdvancedAgendaService::getAvailableSlotsForProfessional($professional, $date);
        
        $this->json([
            'professional_id' => $professionalId,
            'date' => $date,
            'slots' => $slots
        ]);
    }

    private function json(array $data, int $status = 200): void
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}
