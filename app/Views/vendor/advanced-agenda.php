<?php
$calendarData = $calendar_data ?? [];
$view = $view ?? 'week';
$startDate = $start_date ?? date('Y-m-d');
$professionals = $professionals ?? [];
$services = $services ?? [];
?>

<section class="stack stack--spacious">
    <div class="card card--section">
        <div class="section-header section-header--premium section-header--stretch">
            <div>
                <span class="section-kicker">Agenda Profissional</span>
                <h1 class="page-title">Gestão completa de agendamentos</h1>
                <p class="page-subtitle">Visualização <?= $view === 'day' ? 'diária' : ($view === 'month' ? 'mensal' : 'semanal') ?> com múltiplos profissionais e drag & drop.</p>
            </div>
            <div class="inline-actions inline-actions--wrap">
                <div class="view-switcher view-switcher--premium">
                    <a class="btn btn-light <?= $view === 'day' ? 'is-active' : '' ?>" 
                       href="<?= base_url('vendor/advanced-agenda?view=day&date=' . $startDate) ?>">
                        Dia
                    </a>
                    <a class="btn btn-light <?= $view === 'week' ? 'is-active' : '' ?>" 
                       href="<?= base_url('vendor/advanced-agenda?view=week&date=' . $startDate) ?>">
                        Semana
                    </a>
                    <a class="btn btn-light <?= $view === 'month' ? 'is-active' : '' ?>" 
                       href="<?= base_url('vendor/advanced-agenda?view=month&date=' . $startDate) ?>">
                        Mês
                    </a>
                </div>
                <button class="btn btn-secondary" type="button" data-date-navigator>
                    <span class="date-navigator-label"><?= format_date($startDate) ?></span>
                </button>
                <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=' . $view . '&date=' . date('Y-m-d')) ?>">Hoje</a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="dashboard-kpis dashboard-kpis--premium dashboard-kpis--compact">
            <div class="kpi kpi--premium">
                <small>Total de agendamentos</small>
                <strong><?= (int) ($calendarData['summary']['total_appointments'] ?? 0) ?></strong>
            </div>
            <div class="kpi kpi--premium">
                <small>Confirmados</small>
                <strong><?= (int) ($calendarData['summary']['confirmed'] ?? 0) ?></strong>
            </div>
            <div class="kpi kpi--premium">
                <small>Concluídos</small>
                <strong><?= (int) ($calendarData['summary']['completed'] ?? 0) ?></strong>
            </div>
            <div class="kpi kpi--premium">
                <small>Receita</small>
                <strong><?= money($calendarData['summary']['total_revenue'] ?? 0) ?></strong>
            </div>
            <div class="kpi kpi--premium">
                <small>Cancelados</small>
                <strong><?= (int) ($calendarData['summary']['cancelled'] ?? 0) ?></strong>
            </div>
        </div>
    </div>

    <!-- Calendar View -->
    <div class="calendar-container calendar-container--<?= $view ?>">
        <?php if ($view === 'week'): ?>
            <?= $this->render('vendor/agenda-views/week-view', compact('calendarData', 'professionals', 'services', 'startDate')) ?>
        <?php elseif ($view === 'day'): ?>
            <?= $this->render('vendor/agenda-views/day-view', compact('calendarData', 'professionals', 'services', 'startDate')) ?>
        <?php elseif ($view === 'month'): ?>
            <?= $this->render('vendor/agenda-views/month-view', compact('calendarData', 'professionals', 'startDate')) ?>
        <?php endif; ?>
    </div>

    <!-- Quick Appointment Modal -->
    <div class="modal modal--slide" id="quick-appointment-modal" hidden>
        <div class="modal-content modal-content--large">
            <div class="modal-header">
                <h3>Novo Agendamento Rápido</h3>
                <button class="btn btn-action" type="button" data-close-modal>&times;</button>
            </div>
            <form class="form-grid form-grid--premium" method="post" action="<?= base_url('vendor/advanced-agenda/appointments') ?>" data-disable-on-submit>
                <?= csrf_field() ?>
                <input type="hidden" name="view" value="<?= e($view) ?>">
                <input type="hidden" name="date" value="<?= e($startDate) ?>">
                <input type="hidden" name="professional_id" id="modal-professional-id">
                <input type="hidden" name="appointment_date" id="modal-date">
                <input type="hidden" name="start_time" id="modal-start-time">
                
                <div class="form-grid two">
                    <div class="field">
                        <label for="modal-customer-name">Cliente</label>
                        <input id="modal-customer-name" name="customer_name" type="text" required placeholder="Nome completo">
                    </div>
                    <div class="field">
                        <label for="modal-customer-phone">Telefone</label>
                        <input id="modal-customer-phone" name="customer_phone" type="text" required placeholder="WhatsApp">
                    </div>
                </div>
                
                <div class="form-grid two">
                    <div class="field">
                        <label for="modal-service">Serviço</label>
                        <select id="modal-service" name="service_id" required>
                            <option value="">Selecione</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= (int) $service['id'] ?>" 
                                        data-duration="<?= (int) $service['duration_minutes'] ?>"
                                        data-price="<?= (float) $service['price'] ?>">
                                    <?= e($service['title']) ?> · <?= (int) $service['duration_minutes'] ?> min
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="modal-price">Preço</label>
                        <input id="modal-price" name="price" type="text" placeholder="R$ 0,00">
                    </div>
                </div>
                
                <div class="field">
                    <label for="modal-notes">Observações</label>
                    <textarea id="modal-notes" name="notes" rows="3" placeholder="Informações adicionais"></textarea>
                </div>
                
                <div class="field field--checkbox">
                    <input type="checkbox" id="modal-lgpd" name="lgpd_consent" value="1">
                    <label for="modal-lgpd">Cliente concorda com LGPD</label>
                </div>
                
                <div class="form-actions">
                    <button class="btn btn-light" type="button" data-close-modal>Cancelar</button>
                    <button class="btn" type="submit" data-loading-label="Agendando...">Criar Agendamento</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Date Navigator
    const dateNavigator = document.querySelector('[data-date-navigator]');
    if (dateNavigator) {
        const currentView = '<?= $view ?>';
        const currentDate = new Date('<?= $startDate ?>');
        
        dateNavigator.addEventListener('click', function() {
            // Simple date picker implementation
            const newDate = prompt('Digite a data (YYYY-MM-DD):', '<?= $startDate ?>');
            if (newDate && /^\d{4}-\d{2}-\d{2}$/.test(newDate)) {
                window.location.href = `<?= base_url('vendor/advanced-agenda') ?>?view=${currentView}&date=${newDate}`;
            }
        });
    }

    // Quick Appointment Modal
    const modal = document.getElementById('quick-appointment-modal');
    const modalTriggers = document.querySelectorAll('[data-quick-appointment]');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            
            const professionalId = this.dataset.professionalId;
            const date = this.dataset.date;
            const time = this.dataset.time;
            
            document.getElementById('modal-professional-id').value = professionalId || '';
            document.getElementById('modal-date').value = date || '';
            document.getElementById('modal-start-time').value = time || '';
            
            modal.classList.remove('hidden');
            modal.classList.add('is-open');
        });
    });

    // Close modal
    document.querySelectorAll('[data-close-modal]').forEach(btn => {
        btn.addEventListener('click', function() {
            modal.classList.add('hidden');
            modal.classList.remove('is-open');
        });
    });

    // Service price auto-fill
    const serviceSelect = document.getElementById('modal-service');
    const priceInput = document.getElementById('modal-price');
    
    if (serviceSelect && priceInput) {
        serviceSelect.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            const price = option.dataset.price;
            if (price) {
                priceInput.value = parseFloat(price).toFixed(2);
            }
        });
    }

    // Drag and Drop for appointments
    initializeDragAndDrop();
});

function initializeDragAndDrop() {
    const appointments = document.querySelectorAll('.appointment-card--draggable');
    const timeSlots = document.querySelectorAll('.time-slot--droppable');
    
    appointments.forEach(appointment => {
        appointment.draggable = true;
        
        appointment.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('appointmentId', this.dataset.appointmentId);
            this.classList.add('is-dragging');
        });
        
        appointment.addEventListener('dragend', function() {
            this.classList.remove('is-dragging');
        });
    });
    
    timeSlots.forEach(slot => {
        slot.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('is-drag-over');
        });
        
        slot.addEventListener('dragleave', function() {
            this.classList.remove('is-drag-over');
        });
        
        slot.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('is-drag-over');
            
            const appointmentId = e.dataTransfer.getData('appointmentId');
            const newProfessionalId = this.dataset.professionalId;
            const newDate = this.dataset.date;
            const newTime = this.dataset.time;
            
            if (appointmentId && newProfessionalId && newDate && newTime) {
                // AJAX call to update appointment
                updateAppointment(appointmentId, newProfessionalId, newDate, newTime);
            }
        });
    });
}

function updateAppointment(appointmentId, professionalId, date, time) {
    fetch(`<?= base_url('vendor/advanced-agenda/appointments') ?>/${appointmentId}/move`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
        },
        body: JSON.stringify({
            professional_id: professionalId,
            date: date,
            time: time
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Erro ao mover agendamento');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erro ao mover agendamento');
    });
}
</script>

<style>
.calendar-container {
    background: var(--surface);
    border-radius: var(--radius-lg);
    padding: 24px;
    box-shadow: var(--shadow);
}

.view-switcher {
    display: flex;
    gap: 8px;
}

.view-switcher .btn.is-active {
    background: var(--brand);
    color: white;
}

.date-navigator-label {
    font-weight: 600;
    color: var(--brand);
}

.appointment-card--draggable {
    cursor: move;
    transition: transform 0.2s, box-shadow 0.2s;
}

.appointment-card--draggable:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.appointment-card--draggable.is-dragging {
    opacity: 0.5;
    transform: rotate(5deg);
}

.time-slot--droppable {
    min-height: 60px;
    border: 2px dashed transparent;
    transition: all 0.2s;
}

.time-slot--droppable.is-drag-over {
    border-color: var(--brand-alt);
    background: rgba(221, 183, 106, 0.1);
}

.modal--slide {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal--slide.hidden {
    display: none;
}

.modal-content--large {
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    background: white;
    border-radius: var(--radius-lg);
    padding: 24px;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
}

.field--checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
}

.field--checkbox input[type="checkbox"] {
    width: auto;
}
</style>
