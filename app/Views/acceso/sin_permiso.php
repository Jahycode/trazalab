<?= $this->extend('plantilla') ?>

<?= $this->section('contenido') ?>
<p class="caja">Tu perfil no tiene acceso a esta página.</p>
<a class="boton" href="<?= site_url('/') ?>">Volver al inicio</a>
<?= $this->endSection() ?>
