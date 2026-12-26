<?php

use App\Models\UsuarioModel;

// Muestra el mensaje de un campo, si lo tiene.
$error = static fn (string $campo): string => isset($errores[$campo])
    ? '<p class="error-campo" id="error-' . $campo . '">' . esc($errores[$campo]) . '</p>'
    : '';

// Marca el campo con error, también para los lectores de pantalla.
$marca = static fn (string $campo): string => isset($errores[$campo])
    ? 'aria-invalid="true" aria-describedby="error-' . $campo . '"'
    : '';
?>
<?= $this->extend('plantilla') ?>

<?= $this->section('contenido') ?>
<form class="formulario" method="post" action="<?= site_url('usuarios') ?>">
    <?= csrf_field() ?>

    <?php if (isset($errores['general'])) : ?>
        <p class="mensaje-error" role="alert"><?= esc($errores['general']) ?></p>
    <?php elseif ($errores !== []) : ?>
        <p class="mensaje-error" role="alert">Revisa los campos marcados.</p>
    <?php endif ?>

    <div class="grupo">
        <label for="nombre">Nombre</label>
        <input class="campo" id="nombre" name="nombre" maxlength="100" autocomplete="off"
               value="<?= esc($escrito['nombre']) ?>" required <?= $marca('nombre') ?>>
        <?= $error('nombre') ?>
    </div>
    <div class="grupo">
        <label for="correo">Correo</label>
        <input class="campo" id="correo" name="correo" type="email" maxlength="150" autocomplete="off"
               value="<?= esc($escrito['correo']) ?>" required <?= $marca('correo') ?>>
        <?= $error('correo') ?>
    </div>
    <div class="grupo">
        <label for="perfil">Perfil</label>
        <select class="campo" id="perfil" name="perfil" required <?= $marca('perfil') ?>>
            <option value="">Elige un perfil</option>
            <?php foreach (UsuarioModel::PERFILES as $valor => $nombre) : ?>
                <option value="<?= $valor ?>" <?= $escrito['perfil'] === $valor ? 'selected' : '' ?>><?= esc($nombre) ?></option>
            <?php endforeach ?>
        </select>
        <?= $error('perfil') ?>
    </div>
    <div class="grupo">
        <label for="clave">Contraseña inicial</label>
        <input class="campo" id="clave" name="clave" type="password" minlength="8" maxlength="72"
               autocomplete="new-password" required <?= $marca('clave') ?>>
        <?= $error('clave') ?>
    </div>
    <div class="grupo">
        <label for="clave_repetida">Repite la contraseña</label>
        <input class="campo" id="clave_repetida" name="clave_repetida" type="password" maxlength="72"
               autocomplete="new-password" required <?= $marca('clave_repetida') ?>>
        <?= $error('clave_repetida') ?>
    </div>

    <button class="boton guardar">Guardar</button>
    <a class="boton" href="<?= site_url('usuarios') ?>">Cancelar</a>
</form>
<?= $this->endSection() ?>
