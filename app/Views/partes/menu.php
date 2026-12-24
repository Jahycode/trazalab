<?php
// Cada opción lleva su ruta. Las que tienen null todavía no están construidas.
$secciones = [
    'Mantenciones' => [
        'Abrir mantención'        => null,
        'Registrar armado'        => null,
        'Registrar etapa'         => null,
        'Derivar a L2'            => null,
        'Registrar salida o baja' => null,
    ],
    'Diagnóstico L2' => [
        'Lista de espera' => null,
    ],
    'Consultas' => [
        'Módems por etapa'      => 'etapas',
        'Historia de un módem' => null,
    ],
    'Indicadores' => [
        'Dashboard'      => null,
        'Exportar a CSV' => null,
    ],
    'Administración' => [
        'Usuarios'            => null,
        'Lotes y proveedores' => null,
        'Tarjetas SIM'        => null,
        'Módems'              => null,
        'Fallas'              => null,
        'Firmware'            => null,
    ],
];
?>
<nav class="menu" aria-label="Menú principal">
    <?php foreach ($secciones as $seccion => $opciones) : ?>
        <details open>
            <summary><?= esc($seccion) ?></summary>
            <?php foreach ($opciones as $nombre => $ruta) : ?>
                <?php if ($ruta === null) : ?>
                    <span><?= esc($nombre) ?></span>
                <?php elseif (url_is($ruta . '*')) : ?>
                    <a class="activo" aria-current="page" href="<?= site_url($ruta) ?>"><?= esc($nombre) ?></a>
                <?php else : ?>
                    <a href="<?= site_url($ruta) ?>"><?= esc($nombre) ?></a>
                <?php endif ?>
            <?php endforeach ?>
        </details>
    <?php endforeach ?>
</nav>
