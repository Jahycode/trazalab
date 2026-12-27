<!DOCTYPE html>
<html lang="es">
<body style="margin: 0; padding: 20px; background: #f5f5f5; font-family: Arial, sans-serif; font-size: 14px; color: #333;">
    <div style="max-width: 480px; margin: 0 auto; padding: 20px; background: #fff; border: 1px solid #ddd; border-radius: 4px;">
        <h1 style="margin: 0 0 15px; font-size: 20px; color: #337ab7;">TrazaLab</h1>
        <p>Hola, <?= esc($nombre) ?>:</p>
        <p>Pediste cambiar tu contraseña. Usa este botón para elegir una nueva:</p>
        <p style="margin: 20px 0;">
            <a href="<?= esc($enlace) ?>" style="padding: 10px 16px; background: #337ab7; border-radius: 4px; color: #fff; text-decoration: none;">Elegir contraseña</a>
        </p>
        <p>El enlace sirve una sola vez y vence en 30 minutos.</p>
        <p style="color: #777;">Si no lo pediste, ignora este correo: tu contraseña sigue igual.</p>
    </div>
</body>
</html>
