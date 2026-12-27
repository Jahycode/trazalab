<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo) ?> · TrazaLab</title>
    <link rel="stylesheet" href="<?= base_url('css/trazalab.css') . '?v=' . filemtime(FCPATH . 'css/trazalab.css') ?>">
</head>
<body>
    <main class="acceso">
        <p class="logo">TrazaLab</p>
        <p class="bajada">Mantención de módems</p>
        <?= $this->renderSection('contenido') ?>
    </main>

    <script src="<?= base_url('js/trazalab.js') . '?v=' . filemtime(FCPATH . 'js/trazalab.js') ?>"></script>
</body>
</html>
