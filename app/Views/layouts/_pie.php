<?php
/**
 * Parcial de cierre de layout: pie institucional y carga ordenada de scripts externos.
 */
$incluirGraficos = !empty($conGraficos);
$scriptsExtra    = isset($extraJs) && is_array($extraJs) ? $extraJs : [];
?>
        </main>

        <footer class="taller-pie">
            <span>Taller de Confección Pirapó · Atelier &amp; Gestión Integral</span>
            <span><?= date('Y') ?></span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<?php if ($incluirGraficos): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<?php endif; ?>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?php foreach ($scriptsExtra as $rutaJs): ?>
<script src="<?= base_url($rutaJs) ?>"></script>
<?php endforeach; ?>
</body>
</html>
