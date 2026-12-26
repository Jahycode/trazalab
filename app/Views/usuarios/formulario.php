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
<form class="formulario" method="post" action="<?= site_url($id === null ? 'usuarios' : 'usuarios/' . $id) ?>">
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
        <div class="con-dominio">
            <input class="campo" id="correo" name="correo" maxlength="100" autocomplete="off" autocapitalize="none"
                   spellcheck="false" pattern="[A-Za-z0-9._\-]+"
                   title="Solo letras sin tilde, números, punto, guion o guion bajo"
                   value="<?= esc($escrito['correo']) ?>" required <?= $marca('correo') ?>>
            <span>@<?= esc($dominio) ?></span>
        </div>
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
    <?php if ($id === null) : ?>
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
    <div class="grupo">
        <label class="casilla">
            <input class="mostrar-claves" type="checkbox">
            Mostrar las contraseñas
        </label>
    </div>
    <?php else : ?>
    <div class="grupo">
        <label class="casilla">
            <input name="activo" type="checkbox" value="1" <?= $escrito['activo'] ? 'checked' : '' ?>>
            Cuenta activa
        </label>
    </div>
    <?php endif ?>

    <button class="boton guardar">Guardar</button>
    <a class="boton" href="<?= site_url('usuarios') ?>">Cancelar</a>
</form>
<?= $this->endSection() ?>
