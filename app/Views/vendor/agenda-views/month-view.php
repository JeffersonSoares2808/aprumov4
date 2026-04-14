<?php
$calendarData = $calendar_data ?? [];
$professionals = $professionals ?? [];
$startDate = $start_date ?? date('Y-m-d');
$calendar = $calendarData['calendar'] ?? [];
$summary = $calendarData['summary'] ?? [];
?>

<div class="month-calendar month-calendar--premium">
    <!-- Month Navigation -->
    <div class="month-navigation">
        <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=month&date=' . date('Y-m-01', strtotime($startDate . ' -1 month'))) ?>">
            &larr; Mês anterior
        </a>
        <div class="month-title">
            <strong><?= strftime('%B %Y', strtotime($startDate)) ?></strong>
        </div>
        <a class="btn btn-light" href="<?= base_url('vendor/advanced-agenda?view=month&date=' . date('Y-m-01', strtotime($startDate . ' +1 month'))) ?>">
            Próximo mês &rarr;
        </a>
    </div>

    <!-- Month Summary -->
    <div class="month-summary">
        <div class="summary-card">
            <div class="summary-item">
                <span class="summary-label">Total de Agendamentos</span>
                <span class="summary-value"><?= (int) ($summary['total_appointments'] ?? 0) ?></span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Confirmados</span>
                <span class="summary-value"><?= (int) ($summary['confirmed'] ?? 0) ?></span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Concluídos</span>
                <span class="summary-value"><?= (int) ($summary['completed'] ?? 0) ?></span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Receita</span>
                <span class="summary-value"><?= money($summary['total_revenue'] ?? 0) ?></span>
            </div>
        </div>
    </div>

    <!-- Calendar Grid -->
    <div class="month-grid">
        <!-- Weekday Headers -->
        <div class="weekday-headers">
            <div class="weekday-header">Dom</div>
            <div class="weekday-header">Seg</div>
            <div class="weekday-header">Ter</div>
            <div class="weekday-header">Qua</div>
            <div class="weekday-header">Qui</div>
            <div class="weekday-header">Sex</div>
            <div class="weekday-header">Sáb</div>
        </div>

        <!-- Calendar Weeks -->
        <?php foreach ($calendar as $weekData): ?>
            <div class="calendar-week">
                <?php foreach ($weekData['professionals'] as $professionalData): ?>
                    <div class="professional-week-row">
                        <div class="professional-week-header">
                            <div class="professional-color" style="background-color: <?= e($professionalData['color']) ?>"></div>
                            <span class="professional-name"><?= e($professionalData['name']) ?></span>
                        </div>
                        
                        <?php foreach ($professionalData['days'] as $dayData): ?>
                            <?php
                            $date = $dayData['date'];
                            $appointmentCount = $dayData['appointment_count'];
                            $hasAvailability = $dayData['has_availability'];
                            $isToday = $dayData['is_today'];
                            $isEmpty = empty($date);
                            ?>

                            <div class="calendar-day <?= $isEmpty ? 'is-empty' : '' ?> <?= $isToday ? 'is-today' : '' ?>">
                                <?php if ($isEmpty): ?>
                                    <div class="empty-day"></div>
                                <?php else: ?>
                                    <div class="day-content">
                                        <div class="day-number"><?= date('d', strtotime($date)) ?></div>
                                        
                                        <?php if ($hasAvailability): ?>
                                            <div class="day-availability">
                                                <?php if ($appointmentCount > 0): ?>
                                                    <div class="appointment-count" 
                                                         title="<?= $appointmentCount ?> agendamento(s)"
                                                         data-quick-appointment
                                                         data-professional-id="<?= $professionalData['id'] ?>"
                                                         data-date="<?= $date ?>">
                                                        <?= $appointmentCount ?>
                                                    </div>
                                                <?php else: ?>
                                                    <button class="add-appointment-btn"
                                                            data-quick-appointment
                                                            data-professional-id="<?= $professionalData['id'] ?>"
                                                            data-date="<?= $date ?>"
                                                            title="Adicionar agendamento">
                                                        +
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="day-unavailable">
                                                <span class="unavailable-indicator">×</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Legend -->
    <div class="calendar-legend">
        <div class="legend-item">
            <div class="legend-color" style="background: var(--success)"></div>
            <span>Disponível com agendamentos</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background: var(--brand)"></div>
            <span>Disponível sem agendamentos</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background: var(--ink-soft)"></div>
            <span>Indisponível</span>
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background: var(--warning)"></div>
            <span>Hoje</span>
        </div>
    </div>
</div>

<style>
.month-calendar {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.month-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid var(--line);
}

.month-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--ink);
}

.month-summary {
    padding: 16px;
    background: var(--surface-soft);
    border-bottom: 1px solid var(--line);
}

.summary-card {
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.summary-item {
    text-align: center;
}

.summary-label {
    display: block;
    font-size: 0.8rem;
    color: var(--ink-soft);
    margin-bottom: 4px;
}

.summary-value {
    display: block;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--brand);
}

.month-grid {
    padding: 16px;
}

.weekday-headers {
    display: grid;
    grid-template-columns: 60px repeat(7, 1fr);
    gap: 1px;
    background: var(--line);
    margin-bottom: 1px;
}

.weekday-header {
    background: var(--surface-soft);
    padding: 8px;
    text-align: center;
    font-weight: 600;
    font-size: 0.8rem;
    color: var(--ink-soft);
}

.calendar-week {
    display: flex;
    flex-direction: column;
    gap: 1px;
    background: var(--line);
}

.professional-week-row {
    display: grid;
    grid-template-columns: 60px repeat(7, 1fr);
    gap: 1px;
    background: var(--line);
}

.professional-week-header {
    background: var(--surface-soft);
    padding: 8px 4px;
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.7rem;
}

.professional-color {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

.professional-name {
    font-weight: 500;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.calendar-day {
    background: white;
    min-height: 60px;
    padding: 4px;
    position: relative;
}

.calendar-day.is-empty {
    background: transparent;
}

.calendar-day.is-today {
    background: var(--warning);
}

.empty-day {
    width: 100%;
    height: 100%;
}

.day-content {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.day-number {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 4px;
}

.day-availability {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.appointment-count {
    background: var(--success);
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s;
}

.appointment-count:hover {
    transform: scale(1.1);
}

.add-appointment-btn {
    background: var(--brand);
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    font-weight: bold;
    transition: all 0.2s;
}

.add-appointment-btn:hover {
    background: var(--brand-alt);
    transform: scale(1.1);
}

.day-unavailable {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.unavailable-indicator {
    color: var(--ink-soft);
    font-size: 1.2rem;
    font-weight: bold;
}

.calendar-legend {
    display: flex;
    justify-content: center;
    gap: 24px;
    padding: 16px;
    background: var(--surface-soft);
    border-top: 1px solid var(--line);
    flex-wrap: wrap;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: var(--ink-soft);
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 2px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .professional-week-row {
        grid-template-columns: 50px repeat(7, 1fr);
    }
    
    .weekday-headers {
        grid-template-columns: 50px repeat(7, 1fr);
    }
    
    .professional-week-header {
        font-size: 0.6rem;
    }
    
    .calendar-day {
        min-height: 50px;
        padding: 2px;
    }
    
    .day-number {
        font-size: 0.7rem;
    }
    
    .appointment-count,
    .add-appointment-btn {
        width: 20px;
        height: 20px;
        font-size: 0.6rem;
    }
    
    .summary-card {
        flex-direction: column;
        gap: 8px;
    }
    
    .calendar-legend {
        gap: 12px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle appointment count clicks
    const appointmentCounts = document.querySelectorAll('.appointment-count');
    appointmentCounts.forEach(count => {
        count.addEventListener('click', function() {
            const professionalId = this.dataset.professionalId;
            const date = this.dataset.date;
            
            // Navigate to day view for this professional and date
            window.location.href = `<?= base_url('vendor/advanced-agenda') ?>?view=day&date=${date}&professional=${professionalId}`;
        });
    });

    // Handle add appointment buttons
    const addButtons = document.querySelectorAll('.add-appointment-btn');
    addButtons.forEach(button => {
        button.addEventListener('click', function() {
            const professionalId = this.dataset.professionalId;
            const date = this.dataset.date;
            
            // Open quick appointment modal
            document.getElementById('modal-professional-id').value = professionalId;
            document.getElementById('modal-date').value = date;
            
            document.getElementById('quick-appointment-modal').classList.remove('hidden');
            document.getElementById('quick-appointment-modal').classList.add('is-open');
        });
    });

    // Keyboard navigation
    let currentFocus = -1;
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
            e.preventDefault();
            navigateCalendar(e.key === 'ArrowRight' ? 1 : -1);
        } else if (e.key === 'Enter' && currentFocus >= 0) {
            const focusedElement = document.querySelector('.calendar-day:focus');
            if (focusedElement) {
                focusedElement.click();
            }
        }
    });

    function navigateCalendar(direction) {
        const focusableElements = document.querySelectorAll('.calendar-day:not(.is-empty)');
        if (focusableElements.length === 0) return;
        
        currentFocus += direction;
        
        if (currentFocus < 0) currentFocus = focusableElements.length - 1;
        if (currentFocus >= focusableElements.length) currentFocus = 0;
        
        focusableElements[currentFocus].focus();
    }
});
</script>
