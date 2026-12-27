<?php $correo = session()->getFlashdata('correo') ?? ''; ?>
<?= $this->extend('acceso/base') ?>

<?= $this->section('contenido') ?>
<form class="caja" method="post" action="<?= site_url('ingreso') ?>">
    <?= csrf_field() ?>
    <h1>Ingreso de usuario</h1>

    <?php if (session()->getFlashdata('error')) : ?>
        <p class="mensaje-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php elseif (session()->getFlashdata('mensaje')) : ?>
        <p class="mensaje-ok" role="status"><?= esc(session()->getFlashdata('mensaje')) ?></p>
    <?php endif ?>

    <div class="grupo">
        <label for="correo">Correo</label>
        <input class="campo" id="correo" name="correo" type="email" autocomplete="username"
               value="<?= esc($correo) ?>" required <?= $correo === '' ? 'autofocus' : '' ?>>
    </div>
    <div class="grupo">
        <label for="clave">Contraseña</label>
        <input class="campo" id="clave" name="clave" type="password" autocomplete="current-password"
               required <?= $correo === '' ? '' : 'autofocus' ?>>
    </div>
    <button class="boton guardar">Entrar</button>
    <p class="enlace"><a href="<?= site_url('recuperar') ?>">¿Olvidaste tu contraseña?</a></p>
</form>
<?= $this->endSection() ?>
