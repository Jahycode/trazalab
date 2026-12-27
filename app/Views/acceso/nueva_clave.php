<?= $this->extend('acceso/base') ?>

<?= $this->section('contenido') ?>
<form class="caja" method="post" action="<?= site_url('recuperar/' . $codigo) ?>">
    <?= csrf_field() ?>
    <h1>Elige tu contraseña</h1>

    <?php if ($error !== null) : ?>
        <p class="mensaje-error" role="alert"><?= esc($error) ?></p>
    <?php endif ?>

    <div class="grupo">
        <label for="clave">Contraseña nueva</label>
        <input class="campo" id="clave" name="clave" type="password" minlength="8" maxlength="72"
               autocomplete="new-password" required autofocus>
    </div>
    <div class="grupo">
        <label for="clave_repetida">Repite la contraseña</label>
        <input class="campo" id="clave_repetida" name="clave_repetida" type="password" maxlength="72"
               autocomplete="new-password" required>
    </div>
    <div class="grupo">
        <label class="casilla">
            <input class="mostrar-claves" type="checkbox">
            Mostrar las contraseñas
        </label>
    </div>
    <button class="boton guardar">Guardar</button>
</form>
<?= $this->endSection() ?>
