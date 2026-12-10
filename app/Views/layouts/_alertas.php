<?php
/**
 * Parcial reutilizable para mostrar mensajes flash de exito, error e informacion.
 */
$mensajeExito = session()->getFlashdata('mensaje') ?? session()->getFlashdata('success');
$mensajeError = session()->getFlashdata('error');
$listaErrores = session()->getFlashdata('errores');
$mensajeInfo  = session()->getFlashdata('info');
?>

<?php if (!empty($mensajeExito)): ?>
    <div class="alerta-sistema alerta-exito" role="status">
        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
        <span><?= esc($mensajeExito) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($mensajeError)): ?>
    <div class="alerta-sistema alerta-error" role="alert">
        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
        <span><?= esc($mensajeError) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($listaErrores) && is_array($listaErrores)): ?>
    <div class="alerta-sistema alerta-error" role="alert">
        <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
        <div>
            <strong>Revisá los siguientes datos:</strong>
            <ul class="mb-0 mt-1 ps-3">
                <?php foreach ($listaErrores as $err): ?>
                    <li><?= esc((string) $err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($mensajeInfo)): ?>
    <div class="alerta-sistema alerta-info" role="status">
        <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
        <span><?= esc($mensajeInfo) ?></span>
    </div>
<?php endif; ?>
