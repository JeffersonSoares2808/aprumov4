<?php
$professionals = $professionals ?? [];
$vendor = $vendor ?? [];
?>

<section class="stack stack--spacious">
    <div class="card card--section">
        <div class="section-header section-header--premium">
            <div>
                <span class="section-kicker">Equipe</span>
                <h1 class="page-title">Gerenciar Profissionais</h1>
                <p class="page-subtitle">Adicione profissionais da equipe e configure suas agendas individuais.</p>
            </div>
            <button class="btn" type="button" data-toggle-modal="add-professional-modal">
                Adicionar Profissional
            </button>
        </div>

        <!-- Professional Cards -->
        <div class="professionals-grid">
            <?php if (empty($professionals)): ?>
                <div class="empty-state empty-state--premium">
                    <div class="empty-state-icon">+<div class="team-icon">people</div></div>
                    <h3>Nenhum profissional cadastrado</h3>
                    <p>Comece adicionando os profissionais que farão parte da sua equipe.</p>
                    <button class="btn" type="button" data-toggle-modal="add-professional-modal">
                        Adicionar Primeiro Profissional
                    </button>
                </div>
            <?php else: ?>
                <?php foreach ($professionals as $professional): ?>
                    <div class="professional-card <?= $professional['is_active'] ? '' : 'is-inactive' ?>">
                        <div class="professional-card-header">
                            <div class="professional-avatar" style="background-color: <?= e($professional['color']) ?>">
                                <?= strtoupper(substr($professional['name'], 0, 2)) ?>
                            </div>
                            <div class="professional-info">
                                <h3><?= e($professional['name']) ?></h3>
                                <p class="muted"><?= e($professional['email']) ?></p>
                                <?php if ($professional['phone']): ?>
                                    <p class="muted"><?= e($professional['phone']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="professional-status">
                                <span class="badge <?= $professional['is_active'] ? 'badge-success' : 'badge-secondary' ?>">
                                    <?= $professional['is_active'] ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </div>
                        </div>

                        <div class="professional-card-body">
                            <div class="professional-stats">
                                <div class="stat">
                                    <span class="stat-label">Comissão</span>
                                    <span class="stat-value"><?= number_format($professional['commission_rate'], 1) ?>%</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Status</span>
                                    <span class="stat-value"><?= $professional['is_active'] ? 'Disponível' : 'Indisponível' ?></span>
                                </div>
                            </div>

                            <div class="professional-actions">
                                <a class="btn btn-light btn-sm" href="<?= base_url('vendor/professionals/' . $professional['id'] . '/availability') ?>">
                                    Horários
                                </a>
                                <a class="btn btn-light btn-sm" href="<?= base_url('vendor/professionals/' . $professional['id'] . '/exceptions') ?>">
                                    Exceções
                                </a>
                                <button class="btn btn-action btn-sm" onclick="editProfessional(<?= $professional['id'] ?>)">
                                    Editar
                                </button>
                                <form method="post" action="<?= base_url('vendor/professionals/' . $professional['id'] . '/toggle') ?>" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-action btn-sm <?= $professional['is_active'] ? 'btn-warning' : 'btn-success' ?>" type="submit">
                                        <?= $professional['is_active'] ? 'Desativar' : 'Ativar' ?>
                                    </button>
                                </form>
                                <button class="btn btn-action btn-sm btn-danger" onclick="deleteProfessional(<?= $professional['id'] ?>)">
                                    Excluir
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Team Overview -->
    <?php if (!empty($professionals)): ?>
        <div class="card card--section">
            <div class="section-header section-header--premium">
                <div>
                    <span class="section-kicker">Visão Geral</span>
                    <h2>Performance da Equipe</h2>
                    <p class="muted">Estatísticas gerais sobre sua equipe de profissionais.</p>
                </div>
            </div>

            <div class="team-overview-grid">
                <div class="overview-card">
                    <div class="overview-icon">people</div>
                    <div class="overview-content">
                        <h3><?= count($professionals) ?></h3>
                        <p>Total de Profissionais</p>
                    </div>
                </div>
                
                <div class="overview-card">
                    <div class="overview-icon">check_circle</div>
                    <div class="overview-content">
                        <h3><?= count(array_filter($professionals, fn($p) => $p['is_active'])) ?></h3>
                        <p>Profissionais Ativos</p>
                    </div>
                </div>
                
                <div class="overview-card">
                    <div class="overview-icon">schedule</div>
                    <div class="overview-content">
                        <h3><?= count(array_filter($professionals, fn($p) => $p['commission_rate'] > 0)) ?></h3>
                        <p>Com Comissão</p>
                    </div>
                </div>
                
                <div class="overview-card">
                    <div class="overview-icon">trending_up</div>
                    <div class="overview-content">
                        <h3><?= number_format(array_sum(array_column($professionals, 'commission_rate')) / count($professionals), 1) ?>%</h3>
                        <p>Comissão Média</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Add Professional Modal -->
<div class="modal modal--slide" id="add-professional-modal" hidden>
    <div class="modal-content">
        <div class="modal-header">
            <h3>Adicionar Profissional</h3>
            <button class="btn btn-action" type="button" data-close-modal>&times;</button>
        </div>
        <form class="form-grid form-grid--premium" method="post" action="<?= base_url('vendor/professionals') ?>" data-disable-on-submit>
            <?= csrf_field() ?>
            
            <div class="field">
                <label for="professional-name">Nome Completo</label>
                <input id="professional-name" name="name" type="text" required placeholder="Nome do profissional">
            </div>
            
            <div class="field">
                <label for="professional-email">E-mail</label>
                <input id="professional-email" name="email" type="email" required placeholder="email@exemplo.com">
            </div>
            
            <div class="field">
                <label for="professional-phone">Telefone (Opcional)</label>
                <input id="professional-phone" name="phone" type="text" placeholder="(00) 00000-0000">
            </div>
            
            <div class="field">
                <label for="professional-color">Cor na Agenda</label>
                <div class="color-picker-wrapper">
                    <input id="professional-color" name="color" type="color" value="#0e2b47">
                    <span class="color-preview"></span>
                </div>
            </div>
            
            <div class="field">
                <label for="professional-commission">Taxa de Comissão (%)</label>
                <input id="professional-commission" name="commission_rate" type="number" min="0" max="100" step="0.1" value="0" placeholder="0.0">
            </div>
            
            <div class="form-actions">
                <button class="btn btn-light" type="button" data-close-modal>Cancelar</button>
                <button class="btn" type="submit" data-loading-label="Adicionando...">Adicionar Profissional</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Professional Modal (Dynamically populated) -->
<div class="modal modal--slide" id="edit-professional-modal" hidden>
    <div class="modal-content">
        <div class="modal-header">
            <h3>Editar Profissional</h3>
            <button class="btn btn-action" type="button" data-close-modal>&times;</button>
        </div>
        <form class="form-grid form-grid--premium" id="edit-professional-form" method="post" data-disable-on-submit>
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            
            <div class="field">
                <label for="edit-professional-name">Nome Completo</label>
                <input id="edit-professional-name" name="name" type="text" required>
            </div>
            
            <div class="field">
                <label for="edit-professional-phone">Telefone (Opcional)</label>
                <input id="edit-professional-phone" name="phone" type="text" placeholder="(00) 00000-0000">
            </div>
            
            <div class="field">
                <label for="edit-professional-color">Cor na Agenda</label>
                <div class="color-picker-wrapper">
                    <input id="edit-professional-color" name="color" type="color">
                    <span class="color-preview"></span>
                </div>
            </div>
            
            <div class="field">
                <label for="edit-professional-commission">Taxa de Comissão (%)</label>
                <input id="edit-professional-commission" name="commission_rate" type="number" min="0" max="100" step="0.1" placeholder="0.0">
            </div>
            
            <div class="form-actions">
                <button class="btn btn-light" type="button" data-close-modal>Cancelar</button>
                <button class="btn" type="submit" data-loading-label="Salvando...">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>

<style>
.professionals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 24px;
}

.professional-card {
    background: white;
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    padding: 24px;
    transition: all 0.3s ease;
}

.professional-card:hover {
    box-shadow: var(--shadow);
    transform: translateY(-2px);
}

.professional-card.is-inactive {
    opacity: 0.6;
    background: var(--surface-soft);
}

.professional-card-header {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 20px;
}

.professional-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.professional-info {
    flex: 1;
}

.professional-info h3 {
    margin: 0 0 4px 0;
    font-size: 1.1rem;
    color: var(--ink);
}

.professional-info p {
    margin: 0 0 2px 0;
    font-size: 0.9rem;
}

.professional-status {
    flex-shrink: 0;
}

.professional-card-body {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.professional-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.stat {
    text-align: center;
    padding: 12px;
    background: var(--surface-soft);
    border-radius: var(--radius-md);
}

.stat-label {
    display: block;
    font-size: 0.8rem;
    color: var(--ink-soft);
    margin-bottom: 4px;
}

.stat-value {
    display: block;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--ink);
}

.professional-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.btn-sm {
    font-size: 0.8rem;
    padding: 6px 12px;
}

.team-overview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.overview-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: white;
    border: 1px solid var(--line);
    border-radius: var(--radius-md);
}

.overview-icon {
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

.overview-content h3 {
    margin: 0 0 4px 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--ink);
}

.overview-content p {
    margin: 0;
    font-size: 0.9rem;
    color: var(--ink-soft);
}

.color-picker-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
}

.color-picker-wrapper input[type="color"] {
    width: 60px;
    height: 40px;
    border: none;
    border-radius: var(--radius-sm);
    cursor: pointer;
}

.color-preview {
    width: 40px;
    height: 40px;
    border-radius: var(--radius-sm);
    border: 2px solid var(--line);
}

.badge-success {
    background: var(--success);
    color: var(--success-ink);
}

.badge-secondary {
    background: var(--ink-soft);
    color: white;
}

.btn-warning {
    background: var(--warning-ink);
    color: white;
}

.btn-danger {
    background: var(--danger-ink);
    color: white;
}

@media (max-width: 768px) {
    .professionals-grid {
        grid-template-columns: 1fr;
    }
    
    .professional-stats {
        grid-template-columns: 1fr;
    }
    
    .professional-actions {
        justify-content: flex-start;
    }
    
    .team-overview-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Color picker preview
    const colorInputs = document.querySelectorAll('input[type="color"]');
    colorInputs.forEach(input => {
        const preview = input.parentElement.querySelector('.color-preview');
        if (preview) {
            preview.style.backgroundColor = input.value;
            
            input.addEventListener('input', function() {
                preview.style.backgroundColor = this.value;
            });
        }
    });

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

function editProfessional(professionalId) {
    // Load professional data and open edit modal
    fetch(`<?= base_url('vendor/professionals') ?>/${professionalId}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.professional) {
                const form = document.getElementById('edit-professional-form');
                form.action = `<?= base_url('vendor/professionals') ?>/${professionalId}`;
                
                document.getElementById('edit-professional-name').value = data.professional.name;
                document.getElementById('edit-professional-phone').value = data.professional.phone || '';
                document.getElementById('edit-professional-color').value = data.professional.color;
                document.getElementById('edit-professional-commission').value = data.professional.commission_rate;
                
                // Update color preview
                const colorInput = document.getElementById('edit-professional-color');
                const preview = colorInput.parentElement.querySelector('.color-preview');
                if (preview) {
                    preview.style.backgroundColor = data.professional.color;
                }
                
                document.getElementById('edit-professional-modal').classList.remove('hidden');
                document.getElementById('edit-professional-modal').classList.add('is-open');
            }
        })
        .catch(error => {
            console.error('Error loading professional:', error);
            alert('Erro ao carregar dados do profissional');
        });
}

function deleteProfessional(professionalId) {
    if (confirm('Tem certeza que deseja excluir este profissional? Esta ação não pode ser desfeita.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= base_url('vendor/professionals') ?>/${professionalId}/delete`;
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = 'csrf_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
        
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
