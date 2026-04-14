<?php
if (($show_back_button ?? true) !== true) {
    return;
}

$backLabel = $label ?? 'Voltar';
$backAriaLabel = $aria_label ?? 'Voltar para a tela anterior';
$backFallback = $fallback ?? page_back_url();
$wrapperClass = trim('layout-back-nav ' . ($class ?? ''));
?>
<div class="<?= e($wrapperClass) ?>">
    <button class="back-button back-button--standalone" type="button" data-back-button data-fallback-url="<?= e($backFallback) ?>" aria-label="<?= e($backAriaLabel) ?>">
        <span aria-hidden="true">&larr;</span>
        <span><?= e($backLabel) ?></span>
    </button>
</div>
