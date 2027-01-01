<?php
$tecnicos   = ['tecnico', 'tecnico_senior'];
$supervisor = ['supervisor'];
$todos      = ['tecnico', 'tecnico_senior', 'supervisor'];

// Cada opción lleva su nombre, su ruta y los perfiles que la ven.
// Las rutas en null todavía no están construidas.
$secciones = [
    'Mantenciones' => [
        ['Abrir mantención', null, $supervisor],
        ['Registrar armado', null, $tecnicos],
        ['Registrar etapa', null, $tecnicos],
        ['Derivar a L2', null, $todos],
        ['Registrar salida o baja', null, $supervisor],
    ],
    'Diagnóstico L2' => [
        ['Lista de espera', null, ['tecnico_senior', 'supervisor']],
    ],
    'Consultas' => [
        ['Módems por etapa', 'etapas', $todos],
        ['Historia de un módem', 'historia', $todos],
    ],
    'Indicadores' => [
        ['Dashboard', null, $supervisor],
        ['Exportar a CSV', null, $supervisor],
    ],
    'Administración' => [
        ['Usuarios', 'usuarios', $supervisor],
        ['Lotes y proveedores', null, $supervisor],
        ['Tarjetas SIM', null, $supervisor],
        ['Módems', null, $supervisor],
        ['Fallas', null, $supervisor],
        ['Firmware', null, $supervisor],
    ],
];

$perfil = session('usuario')['perfil'];
?>
<nav class="menu" aria-label="Menú principal">
    <?php foreach ($secciones as $seccion => $opciones) : ?>
        <?php
        // Deja solo las opciones de este perfil. Si no queda ninguna, la sección no aparece.
        $opciones = array_filter($opciones, static fn ($opcion) => in_array($perfil, $opcion[2], true));

        if ($opciones === []) {
            continue;
        }
        ?>
        <details open>
            <summary><?= esc($seccion) ?></summary>
            <?php foreach ($opciones as [$nombre, $ruta]) : ?>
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
