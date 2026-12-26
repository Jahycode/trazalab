<?php $correo = session()->getFlashdata('correo') ?? ''; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingreso · TrazaLab</title>
    <link rel="stylesheet" href="<?= base_url('css/trazalab.css') . '?v=' . filemtime(FCPATH . 'css/trazalab.css') ?>">
</head>
<body>
    <main class="acceso">
        <p class="logo">TrazaLab</p>
        <p class="bajada">Mantención de módems</p>

        <form class="caja" method="post" action="<?= site_url('ingreso') ?>">
            <?= csrf_field() ?>
            <h1>Ingreso de usuario</h1>

            <?php if (session()->getFlashdata('error')) : ?>
                <p class="mensaje-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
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
        </form>
    </main>
</body>
</html>
