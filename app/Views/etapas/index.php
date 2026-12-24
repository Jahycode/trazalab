<?= $this->extend('plantilla') ?>

<?= $this->section('contenido') ?>
<?php if ($etapas === []) : ?>
    <p class="caja">Todavía no hay datos para mostrar.</p>
<?php else : ?>
    <table class="tabla">
        <thead>
            <tr>
                <th>Etapa</th>
                <th class="numero">Módems</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etapas as $fila) : ?>
                <tr>
                    <td><?= esc($fila['etapa']) ?></td>
                    <td class="numero"><?= esc($fila['cantidad']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif ?>
<?= $this->endSection() ?>
