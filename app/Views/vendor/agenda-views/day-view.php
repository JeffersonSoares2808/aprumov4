<?php
$calendarData = $calendar_data ?? [];
$professionals = $professionals ?? [];
$services = $services ?? [];
$startDate = $start_date ?? date('Y-m-d');
$timeSlots = $calendarData['time_slots'] ?? [];
$calendar = $calendarData['professionals'] ?? [];
?>

<div class="day-calendar day-calendar--premium">
    <!-- Date Navigation -->
    <div class="day-navigation">
        <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=day&date=' . date('Y-m-d', strtotime($startDate . ' -1 day'))) ?>">
            &larr; Dia anterior
        </a>
        <div class="day-title">
            <strong><?= format_date($startDate) ?></strong>
            <?php if ($startDate === date('Y-m-d')): ?>
                <span class="today-badge">Hoje</span>
            <?php endif; ?>
        </div>
        <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=day&date=' . date('Y-m-d', strtotime($startDate . ' +1 day'))) ?>">
            Próximo dia &rarr;
        </a>
    </div>

    <!-- Timeline View -->
    <div class="timeline-container">
        <!-- Time Column -->
        <div class="time-column">
            <div class="time-header">Horário</div>
            <?php foreach ($timeSlots as $time): ?>
                <div class="time-slot">
                    <?= $time ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Professional Columns -->
        <?php foreach ($calendar as $professionalData): ?>
            <div class="professional-column">
                <div class="professional-header">
                    <div class="professional-info">
                        <div class="professional-color" style="background-color: <?= e($professionalData['color']) ?>"></div>
                        <div>
                            <strong><?= e($professionalData['name']) ?></strong>
                            <div class="muted"><?= count($professionalData['appointments']) ?> agendamentos</div>
                        </div>
                    </div>
                    <button class="btn btn-action" data-quick-appointment 
                            data-professional-id="<?= $professionalData['id'] ?>"
                            data-date="<?= $startDate ?>">
                        +
                    </button>
                </div>

                <!-- Time Slots for this professional -->
                <div class="time-slots-container">
                    <?php foreach ($timeSlots as $time): ?>
                        <div class="professional-time-slot time-slot--droppable"
                             data-professional-id="<?= $professionalData['id'] ?>"
                             data-date="<?= $startDate ?>"
                             data-time="<?= $time ?>">
                            <?php
                            $appointmentAtTime = null;
                            foreach ($professionalData['appointments'] as $appointment) {
                                if (date('H:i', strtotime($appointment['start_time'])) === $time) {
                                    $appointmentAtTime = $appointment;
                                    break;
                                }
                            }
                            ?>

                            <?php if ($appointmentAtTime): ?>
                                <div class="appointment-block appointment-card--draggable" 
                                     data-appointment-id="<?= $appointmentAtTime['id'] ?>"
                                     style="background-color: <?= e($professionalData['color']) ?>20; border-left: 4px solid <?= e($professionalData['color']) ?>">
                                    <div class="appointment-block-header">
                                        <strong><?= e($appointmentAtTime['customer_name']) ?></strong>
                                        <span class="badge <?= status_class($appointmentAtTime['status']) ?>">
                                            <?= e(status_label($appointmentAtTime['status'])) ?>
                                        </span>
                                    </div>
                                    <div class="appointment-block-body">
                                        <div class="muted"><?= e($appointmentAtTime['service_title'] ?? '') ?></div>
                                        <div class="appointment-duration">
                                            <?= (int) $appointmentAtTime['duration_minutes'] ?> min · <?= money($appointmentAtTime['price']) ?>
                                        </div>
                                    </div>
                                    <div class="appointment-block-actions">
                                        <button class="btn btn-action btn-xs" onclick="editAppointment(<?= $appointmentAtTime['id'] ?>)">
                                            Editar
                                        </button>
                                        <button class="btn btn-action btn-xs btn-danger" onclick="deleteAppointment(<?= $appointmentAtTime['id'] ?>)">
                                            Excluir
                                        </button>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php
                                $isAvailable = false;
                                $workingHours = $professionalData['working_hours'];
                                
                                if ($workingHours) {
                                    $slotTime = strtotime($startDate . ' ' . $time . ':00');
                                    $workStart = strtotime($startDate . ' ' . $workingHours['start_time']);
                                    $workEnd = strtotime($startDate . ' ' . $workingHours['end_time']);
                                    
                                    if ($slotTime >= $workStart && $slotTime < $workEnd) {
                                        $isAvailable = true;
                                    }
                                }
                                ?>

                                <?php if ($isAvailable): ?>
                                    <button class="available-slot-btn" 
                                            data-quick-appointment
                                            data-professional-id="<?= $professionalData['id'] ?>"
                                            data-date="<?= $startDate ?>"
                                            data-time="<?= $time ?>">
                                        <span class="available-slot-icon">+</span>
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Summary Panel -->
    <div class="day-summary-panel">
        <h4>Resumo do Dia</h4>
        <div class="summary-grid">
            <?php foreach ($calendar as $professionalData): ?>
                <div class="professional-summary">
                    <div class="professional-summary-header">
                        <div class="professional-color" style="background-color: <?= e($professionalData['color']) ?>"></div>
                        <strong><?= e($professionalData['name']) ?></strong>
                    </div>
                    <div class="professional-summary-stats">
                        <div class="stat">
                            <span class="stat-label">Agendados</span>
                            <span class="stat-value"><?= count($professionalData['appointments']) ?></span>
                        </div>
                        <div class="stat">
                            <span class="stat-label">Confirmados</span>
                            <span class="stat-value">
                                <?= count(array_filter($professionalData['appointments'], fn($a) => $a['status'] === 'confirmed')) ?>
                            </span>
                        </div>
                        <div class="stat">
                            <span class="stat-label">Receita</span>
                            <span class="stat-value">
                                <?= money(array_sum(array_column($professionalData['appointments'], 'price'))) ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.day-calendar {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.day-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid var(--line);
}

.day-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: 8px;
}

.today-badge {
    background: var(--success);
    color: white;
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 500;
}

.timeline-container {
    display: grid;
    grid-template-columns: 80px repeat(auto-fit, minmax(300px, 1fr));
    min-height: 600px;
    overflow-x: auto;
}

.time-column {
    background: var(--surface-soft);
    border-right: 2px solid var(--line);
}

.time-header {
    padding: 12px 8px;
    background: var(--brand);
    color: white;
    font-weight: 600;
    text-align: center;
    font-size: 0.9rem;
}

.time-slot {
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    color: var(--ink-soft);
    border-bottom: 1px solid var(--line);
    font-weight: 500;
}

.professional-column {
    border-right: 1px solid var(--line);
}

.professional-header {
    padding: 12px;
    background: var(--surface-soft);
    border-bottom: 2px solid var(--line);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.professional-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.professional-color {
    width: 16px;
    height: 16px;
    border-radius: 50%;
}

.time-slots-container {
    max-height: 500px;
    overflow-y: auto;
}

.professional-time-slot {
    height: 60px;
    border-bottom: 1px solid var(--line);
    position: relative;
    transition: background-color 0.2s;
}

.professional-time-slot:hover {
    background-color: var(--surface-soft);
}

.appointment-block {
    position: absolute;
    top: 4px;
    left: 4px;
    right: 4px;
    bottom: 4px;
    border-radius: var(--radius-sm);
    padding: 8px;
    cursor: move;
    overflow: hidden;
    z-index: 10;
}

.appointment-block-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 4px;
}

.appointment-block-header strong {
    font-size: 0.8rem;
    line-height: 1.2;
}

.appointment-block-header .badge {
    font-size: 0.6rem;
    padding: 1px 4px;
}

.appointment-block-body {
    font-size: 0.7rem;
    margin-bottom: 4px;
}

.appointment-duration {
    font-weight: 500;
    color: var(--brand);
}

.appointment-block-actions {
    display: flex;
    gap: 4px;
    opacity: 0;
    transition: opacity 0.2s;
}

.appointment-block:hover .appointment-block-actions {
    opacity: 1;
}

.available-slot-btn {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--brand);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    z-index: 5;
}

.available-slot-btn:hover {
    transform: translate(-50%, -50%) scale(1.1);
    background: var(--brand-alt);
}

.available-slot-icon {
    font-size: 1.2rem;
    font-weight: bold;
}

.day-summary-panel {
    padding: 24px;
    background: var(--surface-soft);
    border-top: 1px solid var(--line);
}

.day-summary-panel h4 {
    margin: 0 0 16px 0;
    color: var(--ink);
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.professional-summary {
    background: white;
    padding: 16px;
    border-radius: var(--radius-md);
    border: 1px solid var(--line);
}

.professional-summary-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}

.professional-summary-stats {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.stat {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-label {
    font-size: 0.8rem;
    color: var(--ink-soft);
}

.stat-value {
    font-weight: 600;
    color: var(--ink);
}

.btn-xs {
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 4px;
}

.btn-danger {
    background: var(--danger-ink);
    color: white;
}

.btn-danger:hover {
    background: #b24842;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize drag and drop
    initializeDragAndDrop();
});

function editAppointment(appointmentId) {
    // Open edit modal or navigate to edit page
    window.location.href = `<?= base_url('vendor/advanced-agenda/appointments') ?>/${appointmentId}/edit`;
}

function deleteAppointment(appointmentId) {
    if (confirm('Tem certeza que deseja excluir este agendamento?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= base_url('vendor/advanced-agenda/appointments') ?>/${appointmentId}/delete`;
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = 'csrf_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
        
        const viewInput = document.createElement('input');
        viewInput.type = 'hidden';
        viewInput.name = 'view';
        viewInput.value = '<?= $view ?>';
        
        const dateInput = document.createElement('input');
        dateInput.type = 'hidden';
        dateInput.name = 'date';
        dateInput.value = '<?= $startDate ?>';
        
        form.appendChild(csrf);
        form.appendChild(viewInput);
        form.appendChild(dateInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
