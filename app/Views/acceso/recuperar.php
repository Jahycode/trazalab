<?= $this->extend('acceso/base') ?>

<?= $this->section('contenido') ?>
<form class="caja" method="post" action="<?= site_url('recuperar') ?>">
    <?= csrf_field() ?>
    <h1>Recuperar contraseña</h1>

    <?php if (session()->getFlashdata('error')) : ?>
        <p class="mensaje-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif ?>

    <p>Escribe tu correo y te enviaremos un enlace para elegir una contraseña nueva.</p>

    <div class="grupo">
        <label for="correo">Correo</label>
        <input class="campo" id="correo" name="correo" type="email" autocomplete="username" required autofocus>
    </div>
    <button class="boton guardar">Enviar enlace</button>
    <p class="enlace"><a href="<?= site_url('ingreso') ?>">Volver al ingreso</a></p>
</form>
<?= $this->endSection() ?>
