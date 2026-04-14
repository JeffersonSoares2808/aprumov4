<?php
$professional = $professional ?? [];
$exceptions = $exceptions ?? [];
$startDate = $start_date ?? date('Y-m-01');
$endDate = $end_date ?? date('Y-m-t');
?>

<section class="stack stack--spacious">
    <div class="card card--section">
        <div class="section-header section-header--premium section-header--stretch">
            <div>
                <span class="section-kicker">Exceções</span>
                <h1 class="page-title">Exceções de <?= e($professional['name']) ?></h1>
                <p class="page-subtitle">Datas específicas com horários diferentes ou indisponibilidade.</p>
            </div>
            <div class="inline-actions">
                <a class="btn btn-light" href="<?= base_url('vendor/professionals') ?>">
                    Voltar para Profissionais
                </a>
                <button class="btn" type="button" data-toggle-modal="add-exception-modal">
                    Adicionar Exceção
                </button>
            </div>
        </div>

        <!-- Date Range Filter -->
        <div class="date-filter">
            <form method="get" action="<?= base_url('vendor/professionals/' . $professional['id'] . '/exceptions') ?>">
                <div class="form-grid three">
                    <div class="field">
                        <label for="start_date">Data Inicial</label>
                        <input type="date" id="start_date" name="start_date" value="<?= e($startDate) ?>">
                    </div>
                    <div class="field">
                        <label for="end_date">Data Final</label>
                        <input type="date" id="end_date" name="end_date" value="<?= e($endDate) ?>">
                    </div>
                    <div class="field">
                        <label>&nbsp;</label>
                        <button class="btn btn-light" type="submit">Filtrar</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Exceptions List -->
        <div class="exceptions-list">
            <?php if (empty($exceptions)): ?>
                <div class="empty-state empty-state--premium">
                    <div class="empty-state-icon">calendar_today</div>
                    <h3>Nenhuma exceção cadastrada</h3>
                    <p>Não há exceções para este profissional no período selecionado.</p>
                    <button class="btn" type="button" data-toggle-modal="add-exception-modal">
                        Adicionar Primeira Exceção
                    </button>
                </div>
            <?php else: ?>
                <div class="exceptions-grid">
                    <?php foreach ($exceptions as $exception): ?>
                        <div class="exception-card <?= $exception['is_available'] ? 'is-available' : 'is-unavailable' ?>">
                            <div class="exception-header">
                                <div class="exception-date">
                                    <div class="date-display">
                                        <?= date('d', strtotime($exception['exception_date'])) ?>
                                    </div>
                                    <div class="month-display">
                                        <?= strftime('%b', strtotime($exception['exception_date'])) ?>
                                    </div>
                                </div>
                                <div class="exception-status">
                                    <span class="badge <?= $exception['is_available'] ? 'badge-success' : 'badge-danger' ?>">
                                        <?= $exception['is_available'] ? 'Disponível' : 'Indisponível' ?>
                                    </span>
                                </div>
                            </div>

                            <div class="exception-body">
                                <?php if ($exception['is_available']): ?>
                                    <div class="exception-hours">
                                        <div class="hours-info">
                                            <strong>Horário especial:</strong>
                                            <?= format_time($exception['start_time']) ?> - <?= format_time($exception['end_time']) ?>
                                        </div>
                                        <div class="hours-duration">
                                            <?= self::calculateDuration($exception['start_time'], $exception['end_time']) ?> horas
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="exception-unavailable">
                                        <div class="unavailable-icon">×</div>
                                        <span>Não atende neste dia</span>
                                    </div>
                                <?php endif; ?>

                                <?php if ($exception['reason']): ?>
                                    <div class="exception-reason">
                                        <strong>Motivo:</strong> <?= e($exception['reason']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="exception-actions">
                                <button class="btn btn-action btn-sm" onclick="editException(<?= $exception['id'] ?>)">
                                    Editar
                                </button>
                                <form method="post" action="<?= base_url('vendor/professionals/' . $professional['id'] . '/exceptions/' . $exception['exception_date'] . '/delete') ?>" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-action btn-sm btn-danger" type="submit" onclick="return confirm('Tem certeza que deseja excluir esta exceção?')">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Statistics -->
    <?php if (!empty($exceptions)): ?>
        <div class="card card--section">
            <div class="section-header section-header--premium">
                <div>
                    <span class="section-kicker">Estatísticas</span>
                    <h2>Resumo do Período</h2>
                    <p class="muted">Análise das exceções no período selecionado.</p>
                </div>
            </div>

            <div class="exception-stats">
                <div class="stat-card">
                    <div class="stat-icon">event_available</div>
                    <div class="stat-content">
                        <h3><?= count(array_filter($exceptions, fn($e) => $e['is_available'])) ?></h3>
                        <p>Dias Disponíveis</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">event_busy</div>
                    <div class="stat-content">
                        <h3><?= count(array_filter($exceptions, fn($e) => !$e['is_available'])) ?></h3>
                        <p>Dias Indisponíveis</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">schedule</div>
                    <div class="stat-content">
                        <h3><?= self::calculateTotalHours($exceptions) ?></h3>
                        <p>Horas Totais</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">today</div>
                    <div class="stat-content">
                        <h3><?= count($exceptions) ?></h3>
                        <p>Total de Exceções</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Add Exception Modal -->
<div class="modal modal--slide" id="add-exception-modal" hidden>
    <div class="modal-content">
        <div class="modal-header">
            <h3>Adicionar Exceção</h3>
            <button class="btn btn-action" type="button" data-close-modal>&times;</button>
        </div>
        <form class="form-grid form-grid--premium" method="post" action="<?= base_url('vendor/professionals/' . $professional['id'] . '/exceptions') ?>" data-disable-on-submit>
            <?= csrf_field() ?>
            
            <div class="field">
                <label for="exception_date">Data</label>
                <input type="date" id="exception_date" name="exception_date" required>
            </div>
            
            <div class="field field--radio">
                <label>Tipo de Exceção</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="is_available" value="1" checked>
                        <span class="radio-label">Disponível com horário especial</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="is_available" value="0">
                        <span class="radio-label">Indisponível neste dia</span>
                    </label>
                </div>
            </div>
            
            <div id="hours_fields">
                <div class="form-grid two">
                    <div class="field">
                        <label for="start_time">Horário de Início</label>
                        <input type="time" id="start_time" name="start_time" value="08:00">
                    </div>
                    <div class="field">
                        <label for="end_time">Horário de Término</label>
                        <input type="time" id="end_time" name="end_time" value="18:00">
                    </div>
                </div>
            </div>
            
            <div class="field">
                <label for="reason">Motivo (Opcional)</label>
                <textarea id="reason" name="reason" rows="3" placeholder="Ex: Feriado, evento especial, etc."></textarea>
            </div>
            
            <div class="form-actions">
                <button class="btn btn-light" type="button" data-close-modal>Cancelar</button>
                <button class="btn" type="submit" data-loading-label="Adicionando...">Adicionar Exceção</button>
            </div>
        </form>
    </div>
</div>

<style>
.date-filter {
    background: var(--surface-soft);
    padding: 16px;
    border-radius: var(--radius-md);
    margin-bottom: 24px;
}

.exceptions-list {
    min-height: 200px;
}

.exceptions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.exception-card {
    background: white;
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    padding: 20px;
    transition: all 0.3s ease;
}

.exception-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.exception-card.is-available {
    border-left: 4px solid var(--success);
}

.exception-card.is-unavailable {
    border-left: 4px solid var(--danger);
}

.exception-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.exception-date {
    display: flex;
    align-items: center;
    gap: 8px;
}

.date-display {
    font-size: 2rem;
    font-weight: 700;
    color: var(--brand);
    line-height: 1;
}

.month-display {
    font-size: 0.9rem;
    color: var(--ink-soft);
    text-transform: uppercase;
}

.exception-body {
    margin-bottom: 16px;
}

.exception-hours {
    margin-bottom: 12px;
}

.hours-info {
    font-size: 0.9rem;
    margin-bottom: 4px;
}

.hours-duration {
    font-size: 0.8rem;
    color: var(--ink-soft);
}

.exception-unavailable {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--danger-ink);
}

.unavailable-icon {
    font-size: 1.5rem;
    font-weight: bold;
}

.exception-reason {
    font-size: 0.8rem;
    color: var(--ink-soft);
    padding: 8px 12px;
    background: var(--surface-soft);
    border-radius: var(--radius-sm);
    margin-top: 8px;
}

.exception-actions {
    display: flex;
    gap: 8px;
}

.exception-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 16px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: white;
    border: 1px solid var(--line);
    border-radius: var(--radius-md);
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--brand);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.stat-content h3 {
    margin: 0 0 4px 0;
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--ink);
}

.stat-content p {
    margin: 0;
    font-size: 0.8rem;
    color: var(--ink-soft);
}

.field--radio {
    margin-bottom: 20px;
}

.radio-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.radio-option {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    padding: 8px;
    border-radius: var(--radius-sm);
    transition: background-color 0.2s;
}

.radio-option:hover {
    background: var(--surface-soft);
}

.radio-option input[type="radio"] {
    width: 18px;
    height: 18px;
}

.radio-label {
    font-size: 0.9rem;
    color: var(--ink);
}

.badge-success {
    background: var(--success);
    color: var(--success-ink);
}

.badge-danger {
    background: var(--danger);
    color: var(--danger-ink);
}

@media (max-width: 768px) {
    .exceptions-grid {
        grid-template-columns: 1fr;
    }
    
    .exception-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .form-grid.three {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle hours fields based on availability
    const availabilityRadios = document.querySelectorAll('input[name="is_available"]');
    const hoursFields = document.getElementById('hours_fields');
    
    availabilityRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === '1') {
                hoursFields.style.display = 'block';
                // Make time fields required
                document.getElementById('start_time').required = true;
                document.getElementById('end_time').required = true;
            } else {
                hoursFields.style.display = 'none';
                // Remove required from time fields
                document.getElementById('start_time').required = false;
                document.getElementById('end_time').required = false;
            }
        });
    });

    // Set minimum date to today
    const dateInput = document.getElementById('exception_date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }

    // Modal handling
    const modals = document.querySelectorAll('.modal');
    const toggleButtons = document.querySelectorAll('[data-toggle-modal]');
    const closeButtons = document.querySelectorAll('[data-close-modal]');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modalId = this.dataset.toggleModal;
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('is-open');
            }
        });
    });

    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('is-open');
            }
        });
    });

    // Close modal on outside click
    modals.forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                this.classList.remove('is-open');
            }
        });
    });
});

function editException(exceptionId) {
    // This would typically load exception data into a modal
    // For now, we'll just show an alert
    alert('Funcionalidade de edição será implementada em breve.');
}

<?php
// Helper functions
private static function calculateDuration(string $startTime, string $endTime): string
{
    $start = new DateTime($startTime);
    $end = new DateTime($endTime);
    $interval = $start->diff($end);
    return $interval->format('%h');
}

private static function calculateTotalHours(array $exceptions): string
{
    $totalHours = 0;
    foreach ($exceptions as $exception) {
        if ($exception['is_available']) {
            $start = new DateTime($exception['start_time']);
            $end = new DateTime($exception['end_time']);
            $interval = $start->diff($end);
            $totalHours += (int) $interval->format('%h');
        }
    }
    return (string) $totalHours;
}
?>
</script>
