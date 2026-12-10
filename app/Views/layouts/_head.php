<?php
/**
 * Parcial de cabecera HTML (<head>) compartida por las vistas del sistema.
 * Incluye Google Fonts, Bootstrap 5.3, Bootstrap Icons, Tom Select (selects escribibles)
 * y la hoja de estilo principal Atelier Nocturno.
 */
$tituloPagina = isset($titulo) && $titulo !== '' ? $titulo . ' · Taller de Confección Pirapó' : 'Taller de Confección Pirapó';
$hojasExtra   = isset($extraCss) && is_array($extraCss) ? $extraCss : [];
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($tituloPagina) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <?php foreach ($hojasExtra as $rutaCss): ?>
        <link rel="stylesheet" href="<?= base_url($rutaCss) ?>">
    <?php endforeach; ?>
</head>
