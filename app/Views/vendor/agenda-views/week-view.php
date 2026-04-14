<?php
$calendarData = $calendar_data ?? [];
$professionals = $professionals ?? [];
$services = $services ?? [];
$startDate = $start_date ?? date('Y-m-d');
$dates = $calendarData['dates'] ?? [];
$timeSlots = $calendarData['time_slots'] ?? [];
$calendar = $calendarData['professionals'] ?? [];
?>

<div class="week-calendar week-calendar--premium">
    <!-- Date Navigation -->
    <div class="week-navigation">
        <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=week&date=' . date('Y-m-d', strtotime($startDate . ' -7 days'))) ?>">
            &larr; Semana anterior
        </a>
        <div class="week-title">
            <strong><?= format_date($dates[0] ?? $startDate) ?> - <?= format_date($dates[6] ?? $startDate) ?></strong>
        </div>
        <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=week&date=' . date('Y-m-d', strtotime($startDate . ' +7 days'))) ?>">
            Próxima semana &rarr;
        </a>
    </div>

    <!-- Calendar Grid -->
    <div class="calendar-grid calendar-grid--week">
        <!-- Header with dates -->
        <div class="calendar-header">
            <div class="time-column-header">Profissional</div>
            <?php foreach ($dates as $date): ?>
                <div class="date-column-header <?= $date === date('Y-m-d') ? 'is-today' : '' ?>">
                    <div class="date-day"><?= date('d', strtotime($date)) ?></div>
                    <div class="date-label"><?= date('D', strtotime($date)) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Professional Rows -->
        <?php foreach ($calendar as $professionalData): ?>
            <div class="professional-row">
                <div class="professional-header">
                    <div class="professional-info">
                        <div class="professional-color" style="background-color: <?= e($professionalData['color']) ?>"></div>
                        <div>
                            <strong><?= e($professionalData['name']) ?></strong>
                            <div class="muted">Ver agenda</div>
                        </div>
                    </div>
                    <button class="btn btn-action" data-quick-appointment 
                            data-professional-id="<?= $professionalData['id'] ?>"
                            data-date="<?= $dates[0] ?? $startDate ?>">
                        +
                    </button>
                </div>

                <!-- Days for this professional -->
                <?php foreach ($dates as $date): ?>
                    <div class="day-column">
                        <?php
                        $dayData = $professionalData['slots'][$date] ?? [];
                        $appointments = $dayData['appointments'] ?? [];
                        $availableSlots = $dayData['available_slots'] ?? [];
                        $workingHours = $dayData['working_hours'] ?? null;
                        ?>

                        <?php if ($workingHours): ?>
                            <div class="working-hours">
                                <div class="working-hours-label">
                                    <?= format_time($workingHours['start_time']) ?> - <?= format_time($workingHours['end_time']) ?>
                                </div>
                                
                                <!-- Appointments -->
                                <div class="appointments-list">
                                    <?php foreach ($appointments as $appointment): ?>
                                        <div class="appointment-card appointment-card--draggable appointment-card--compact" 
                                             data-appointment-id="<?= $appointment['id'] ?>"
                                             style="border-left: 4px solid <?= e($professionalData['color']) ?>">
                                            <div class="appointment-time">
                                                <?= format_time($appointment['start_time']) ?>
                                            </div>
                                            <div class="appointment-info">
                                                <strong><?= e($appointment['customer_name']) ?></strong>
                                                <div class="muted"><?= e($appointment['service_title'] ?? '') ?></div>
                                            </div>
                                            <div class="appointment-status">
                                                <span class="badge <?= status_class($appointment['status']) ?>">
                                                    <?= e(status_label($appointment['status'])) ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Available Slots -->
                                <div class="available-slots">
                                    <?php if (count($availableSlots) > 0): ?>
                                        <button class="btn btn-light btn-xs" 
                                                data-quick-appointment
                                                data-professional-id="<?= $professionalData['id'] ?>"
                                                data-date="<?= $date ?>">
                                            <?= count($availableSlots) ?> horários
                                        </button>
                                    <?php else: ?>
                                        <span class="muted text-xs">Sem horários</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="not-working">
                                <span class="muted text-xs">Não trabalhando</span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Time Slot Detail View (Hidden by default) -->
    <div class="time-slot-detail" id="time-slot-detail" hidden>
        <div class="time-slot-detail-header">
            <h4>Horários Disponíveis</h4>
            <button class="btn btn-action" data-close-detail>&times;</button>
        </div>
        <div class="time-slot-detail-content">
            <!-- Will be populated by JavaScript -->
        </div>
    </div>
</div>

<style>
.week-calendar {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.week-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid var(--line);
}

.week-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--ink);
}

.calendar-grid--week {
    display: grid;
    grid-template-columns: 200px repeat(7, 1fr);
    min-height: 400px;
}

.calendar-header {
    display: contents;
}

.time-column-header {
    padding: 12px 8px;
    background: var(--surface-soft);
    border-bottom: 2px solid var(--line);
    font-weight: 600;
    color: var(--ink-soft);
    text-align: center;
}

.date-column-header {
    padding: 12px 8px;
    background: var(--surface-soft);
    border-bottom: 2px solid var(--line);
    text-align: center;
    min-width: 120px;
}

.date-column-header.is-today {
    background: var(--brand);
    color: white;
}

.date-day {
    font-size: 1.2rem;
    font-weight: 700;
}

.date-label {
    font-size: 0.8rem;
    opacity: 0.8;
}

.professional-row {
    display: contents;
}

.professional-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 8px;
    border-right: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
}

.professional-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.professional-color {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.day-column {
    padding: 8px;
    border-right: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    min-height: 120px;
}

.working-hours {
    height: 100%;
}

.working-hours-label {
    font-size: 0.75rem;
    color: var(--ink-soft);
    margin-bottom: 8px;
}

.appointments-list {
    margin-bottom: 8px;
}

.appointment-card--compact {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius-sm);
    padding: 8px;
    margin-bottom: 4px;
    font-size: 0.8rem;
    cursor: move;
}

.appointment-card--compact:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.appointment-time {
    font-weight: 600;
    color: var(--brand);
    margin-bottom: 2px;
}

.appointment-info {
    margin-bottom: 4px;
}

.appointment-status .badge {
    font-size: 0.7rem;
    padding: 2px 6px;
}

.available-slots {
    text-align: center;
}

.btn-xs {
    font-size: 0.75rem;
    padding: 4px 8px;
}

.not-working {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--ink-soft);
}

.time-slot-detail {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    padding: 24px;
    max-width: 500px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    z-index: 1000;
}

.time-slot-detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.time-slot-detail-content {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 8px;
}

.time-slot-option {
    padding: 8px;
    text-align: center;
    border: 1px solid var(--line);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all 0.2s;
}

.time-slot-option:hover {
    background: var(--brand);
    color: white;
    border-color: var(--brand);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quick appointment slot selection
    const slotButtons = document.querySelectorAll('[data-quick-appointment]');
    const detailModal = document.getElementById('time-slot-detail');
    
    slotButtons.forEach(button => {
        button.addEventListener('click', function() {
            const professionalId = this.dataset.professionalId;
            const date = this.dataset.date;
            
            // Load available slots for this professional and date
            loadAvailableSlots(professionalId, date);
        });
    });

    function loadAvailableSlots(professionalId, date) {
        fetch(`<?= base_url('vendor/advanced-agenda/slots') ?>?professional_id=${professionalId}&date=${date}`)
            .then(response => response.json())
            .then(data => {
                if (data.slots) {
                    showSlotModal(data.slots, professionalId, date);
                }
            })
            .catch(error => {
                console.error('Error loading slots:', error);
            });
    }

    function showSlotModal(slots, professionalId, date) {
        const content = detailModal.querySelector('.time-slot-detail-content');
        content.innerHTML = '';
        
        slots.forEach(slot => {
            const slotElement = document.createElement('div');
            slotElement.className = 'time-slot-option';
            slotElement.textContent = slot.time;
            slotElement.addEventListener('click', function() {
                // Open quick appointment modal with pre-filled data
                openQuickAppointmentModal(professionalId, date, slot.time);
                detailModal.classList.add('hidden');
            });
            content.appendChild(slotElement);
        });
        
        detailModal.classList.remove('hidden');
    }

    function openQuickAppointmentModal(professionalId, date, time) {
        document.getElementById('modal-professional-id').value = professionalId;
        document.getElementById('modal-date').value = date;
        document.getElementById('modal-start-time').value = time;
        
        document.getElementById('quick-appointment-modal').classList.remove('hidden');
        document.getElementById('quick-appointment-modal').classList.add('is-open');
    }

    // Close detail modal
    document.querySelectorAll('[data-close-detail]').forEach(btn => {
        btn.addEventListener('click', function() {
            detailModal.classList.add('hidden');
        });
    });
});
</script>
