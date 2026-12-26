<?php

use App\Models\UsuarioModel;

?>
<?= $this->extend('plantilla') ?>

<?= $this->section('contenido') ?>
<?php if (session()->getFlashdata('mensaje')) : ?>
    <p class="mensaje-ok" role="status"><?= esc(session()->getFlashdata('mensaje')) ?></p>
<?php endif ?>

<p><a class="boton guardar" href="<?= site_url('usuarios/nuevo') ?>">Nuevo usuario</a></p>

<?php if ($usuarios === []) : ?>
    <p class="caja">Todavía no hay datos para mostrar.</p>
<?php else : ?>
    <div class="tabla-ancha">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Perfil</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $fila) : ?>
                    <tr <?= $fila['activo'] ? '' : 'class="inactivo"' ?>>
                        <td><?= esc($fila['nombre']) ?></td>
                        <td><?= esc($fila['correo']) ?></td>
                        <td><?= esc(UsuarioModel::PERFILES[$fila['perfil']]) ?></td>
                        <td><?= $fila['activo'] ? 'Activo' : 'Inactivo' ?></td>
                        <td><a href="<?= site_url('usuarios/' . $fila['id']) ?>" aria-label="Editar a <?= esc($fila['nombre'], 'attr') ?>">Editar</a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
