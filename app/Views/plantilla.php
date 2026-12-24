<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo) ?> · TrazaLab</title>
    <link rel="stylesheet" href="<?= base_url('css/trazalab.css') ?>">
</head>
<body>
    <header class="barra">
        <button class="boton-menu" type="button" aria-label="Menú" aria-expanded="false">☰</button>
        <a class="marca" href="<?= site_url('/') ?>">TrazaLab</a>
    </header>

    <div class="cuerpo">
        <?= $this->include('partes/menu') ?>

        <main class="contenido">
            <h1><?= esc($titulo) ?></h1>
            <?= $this->renderSection('contenido') ?>
        </main>
    </div>

    <script src="<?= base_url('js/trazalab.js') ?>"></script>
</body>
</html>
