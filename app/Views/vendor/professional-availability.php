<?php
$professional = $professional ?? [];
$availability = $availability ?? [];
$weekdays = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
?>

<section class="stack stack--spacious">
    <div class="card card--section">
        <div class="section-header section-header--premium section-header--stretch">
            <div>
                <span class="section-kicker">Disponibilidade</span>
                <h1 class="page-title">Horários de <?= e($professional['name']) ?></h1>
                <p class="page-subtitle">Configure os dias e horários que este profissional atende.</p>
            </div>
            <div class="inline-actions">
                <a class="btn btn-light" href="<?= base_url('vendor/professionals') ?>">
                    Voltar para Profissionais
                </a>
            </div>
        </div>

        <form class="availability-form" method="post" action="<?= base_url('vendor/professionals/' . $professional['id'] . '/availability') ?>" data-disable-on-submit>
            <?= csrf_field() ?>
            
            <div class="availability-grid">
                <?php foreach ($weekdays as $index => $weekday): ?>
                    <?php
                    $dayAvailability = null;
                    foreach ($availability as $avail) {
                        if ((int) $avail['day_of_week'] === $index) {
                            $dayAvailability = $avail;
                            break;
                        }
                    }
                    ?>
                    
                    <div class="availability-day-card">
                        <div class="availability-day-header">
                            <div class="day-toggle">
                                <input type="checkbox" 
                                       id="day_<?= $index ?>" 
                                       name="availability[<?= $index ?>][is_active]" 
                                       value="1" 
                                       <?= $dayAvailability && $dayAvailability['is_active'] ? 'checked' : '' ?>>
                                <label for="day_<?= $index ?>">
                                    <strong><?= $weekday ?></strong>
                                    <span class="day-status">
                                        <?= $dayAvailability && $dayAvailability['is_active'] ? 'Ativo' : 'Inativo' ?>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="availability-hours" id="hours_<?= $index ?>" <?= !$dayAvailability || !$dayAvailability['is_active'] ? 'style="display: none;"' : '' ?>>
                            <div class="form-grid two">
                                <div class="field">
                                    <label for="start_<?= $index ?>">Horário de Início</label>
                                    <input type="time" 
                                           id="start_<?= $index ?>" 
                                           name="availability[<?= $index ?>][start_time]" 
                                           value="<?= $dayAvailability ? substr($dayAvailability['start_time'], 0, 5) : '08:00' ?>"
                                           required>
                                </div>
                                <div class="field">
                                    <label for="end_<?= $index ?>">Horário de Término</label>
                                    <input type="time" 
                                           id="end_<?= $index ?>" 
                                           name="availability[<?= $index ?>][end_time]" 
                                           value="<?= $dayAvailability ? substr($dayAvailability['end_time'], 0, 5) : '18:00' ?>"
                                           required>
                                </div>
                            </div>
                            
                            <div class="day-summary">
                                <span class="summary-text">
                                    <?php if ($dayAvailability && $dayAvailability['is_active']): ?>
                                        Atendimento das <?= substr($dayAvailability['start_time'], 0, 5) ?> às <?= substr($dayAvailability['end_time'], 0, 5) ?>
                                        (<?= self::calculateHours($dayAvailability['start_time'], $dayAvailability['end_time']) ?> horas)
                                    <?php else: ?>
                                        Não atende neste dia
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="form-actions">
                <button class="btn btn-light" type="button" onclick="resetToDefault()">
                    Padrão (Seg-Sex, 8h-18h)
                </button>
                <button class="btn" type="submit" data-loading-label="Salvando...">
                    Salvar Disponibilidade
                </button>
            </div>
        </form>
    </div>

    <!-- Quick Actions -->
    <div class="card card--section">
        <div class="section-header section-header--premium">
            <div>
                <span class="section-kicker">Ações Rápidas</span>
                <h2>Configurações Predefinidas</h2>
                <p class="muted">Aplicar configurações comuns rapidamente.</p>
            </div>
        </div>

        <div class="quick-actions-grid">
            <button class="quick-action-btn" onclick="applyPreset('weekdays')">
                <div class="quick-action-icon">work</div>
                <div class="quick-action-content">
                    <strong>Dias de Semana</strong>
                    <span>Seg-Sex, 8h-18h</span>
                </div>
            </button>
            
            <button class="quick-action-btn" onclick="applyPreset('full_week')">
                <div class="quick-action-icon">calendar_today</div>
                <div class="quick-action-content">
                    <strong>Semana Completa</strong>
                    <span>Seg-Sab, 8h-18h</span>
                </div>
            </button>
            
            <button class="quick-action-btn" onclick="applyPreset('weekend')">
                <div class="quick-action-icon">weekend</div>
                <div class="quick-action-content">
                    <strong>Apenas Finais de Semana</strong>
                    <span>Sáb-Dom, 9h-15h</span>
                </div>
            </button>
            
            <button class="quick-action-btn" onclick="applyPreset('evening')">
                <div class="quick-action-icon">evening</div>
                <div class="quick-action-content">
                    <strong>Turno da Noite</strong>
                    <span>Seg-Sex, 14h-22h</span>
                </div>
            </button>
        </div>
    </div>
</section>

<style>
.availability-form {
    background: white;
}

.availability-grid {
    display: grid;
    gap: 16px;
}

.availability-day-card {
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: all 0.3s ease;
}

.availability-day-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.availability-day-header {
    background: var(--surface-soft);
    padding: 16px;
}

.day-toggle {
    display: flex;
    align-items: center;
    gap: 12px;
}

.day-toggle input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.day-toggle label {
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.day-toggle label strong {
    font-size: 1.1rem;
    color: var(--ink);
}

.day-status {
    font-size: 0.8rem;
    color: var(--ink-soft);
}

.availability-hours {
    padding: 20px 16px;
    border-top: 1px solid var(--line);
    background: white;
}

.day-summary {
    margin-top: 12px;
    padding: 8px 12px;
    background: var(--surface-soft);
    border-radius: var(--radius-sm);
    border-left: 4px solid var(--brand);
}

.summary-text {
    font-size: 0.9rem;
    color: var(--ink);
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid var(--line);
}

.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: white;
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: left;
}

.quick-action-btn:hover {
    box-shadow: var(--shadow);
    transform: translateY(-2px);
}

.quick-action-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--brand);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.quick-action-content strong {
    display: block;
    margin-bottom: 4px;
    color: var(--ink);
}

.quick-action-content span {
    font-size: 0.8rem;
    color: var(--ink-soft);
}

@media (max-width: 768px) {
    .availability-grid {
        gap: 12px;
    }
    
    .quick-actions-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions .btn {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle day availability
    const dayToggles = document.querySelectorAll('.day-toggle input[type="checkbox"]');
    
    dayToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const dayIndex = this.id.replace('day_', '');
            const hoursDiv = document.getElementById('hours_' + dayIndex);
            const statusSpan = this.parentElement.querySelector('.day-status');
            
            if (this.checked) {
                hoursDiv.style.display = 'block';
                statusSpan.textContent = 'Ativo';
            } else {
                hoursDiv.style.display = 'none';
                statusSpan.textContent = 'Inativo';
            }
        });
    });

    // Validate time ranges
    const timeInputs = document.querySelectorAll('input[type="time"]');
    timeInputs.forEach(input => {
        input.addEventListener('change', function() {
            const dayIndex = this.id.replace('start_', '').replace('end_', '');
            const startInput = document.getElementById('start_' + dayIndex);
            const endInput = document.getElementById('end_' + dayIndex);
            
            if (startInput.value && endInput.value) {
                if (startInput.value >= endInput.value) {
                    alert('Horário de término deve ser posterior ao horário de início.');
                    this.value = '';
                }
            }
        });
    });
});

function resetToDefault() {
    if (confirm('Deseja redefinir para o padrão (Seg-Sex, 8h-18h)?')) {
        // Uncheck all days first
        const dayToggles = document.querySelectorAll('.day-toggle input[type="checkbox"]');
        dayToggles.forEach(toggle => {
            toggle.checked = false;
            toggle.dispatchEvent(new Event('change'));
        });
        
        // Set weekdays (1-5 = Monday-Friday)
        for (let i = 1; i <= 5; i++) {
            const toggle = document.getElementById('day_' + i);
            const startInput = document.getElementById('start_' + i);
            const endInput = document.getElementById('end_' + i);
            
            if (toggle && startInput && endInput) {
                toggle.checked = true;
                toggle.dispatchEvent(new Event('change'));
                startInput.value = '08:00';
                endInput.value = '18:00';
            }
        }
    }
}

function applyPreset(preset) {
    const presets = {
        weekdays: {
            active: [1, 2, 3, 4, 5], // Mon-Fri
            start: '08:00',
            end: '18:00'
        },
        full_week: {
            active: [1, 2, 3, 4, 5, 6], // Mon-Sat
            start: '08:00',
            end: '18:00'
        },
        weekend: {
            active: [0, 6], // Sun-Sat
            start: '09:00',
            end: '15:00'
        },
        evening: {
            active: [1, 2, 3, 4, 5], // Mon-Fri
            start: '14:00',
            end: '22:00'
        }
    };
    
    const config = presets[preset];
    if (!config) return;
    
    // Uncheck all days first
    const dayToggles = document.querySelectorAll('.day-toggle input[type="checkbox"]');
    dayToggles.forEach(toggle => {
        toggle.checked = false;
        toggle.dispatchEvent(new Event('change'));
    });
    
    // Apply preset
    config.active.forEach(dayIndex => {
        const toggle = document.getElementById('day_' + dayIndex);
        const startInput = document.getElementById('start_' + dayIndex);
        const endInput = document.getElementById('end_' + dayIndex);
        
        if (toggle && startInput && endInput) {
            toggle.checked = true;
            toggle.dispatchEvent(new Event('change'));
            startInput.value = config.start;
            endInput.value = config.end;
        }
    });
}

<?php
// Helper function to calculate hours
private static function calculateHours(string $startTime, string $endTime): string
{
    $start = new DateTime($startTime);
    $end = new DateTime($endTime);
    $interval = $start->diff($end);
    return $interval->format('%h');
}
?>
</script>
