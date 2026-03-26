<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3c8dbc; color: white; padding: 20px; border-radius: 6px 6px 0 0; }
        .body { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
        .credenciales { background: #fff; border: 2px solid #3c8dbc; border-radius: 6px;
                        padding: 20px; margin: 20px 0; }
        .credenciales p { margin: 8px 0; }
        .label { font-weight: bold; color: #3c8dbc; }
        .value { font-family: monospace; background: #f0f0f0;
                 padding: 2px 8px; border-radius: 3px; }
        .footer { background: #eee; padding: 15px; text-align: center;
                  font-size: 12px; border-radius: 0 0 6px 6px; color: #999; }
        .warning { background: #fff3cd; border: 1px solid #ffc107;
                   padding: 10px; border-radius: 4px; font-size: 13px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0">¡Bienvenido al Sistema de Seguimiento!</h2>
    </div>
    <div class="body">
        <p>Hola <strong><?php echo e($nombre); ?></strong>,</p>
        <p>Tu cuenta ha sido creada exitosamente. A continuación están tus credenciales de acceso:</p>

        <div class="credenciales">
            <p><span class="label">Nombre:</span> <span class="value"><?php echo e($nombre); ?></span></p>
            <p><span class="label">Correo:</span> <span class="value"><?php echo e($email); ?></span></p>
            <p><span class="label">Contraseña:</span> <span class="value"><?php echo e($password); ?></span></p>
            <p><span class="label">Rol:</span> <span class="value"><?php echo e($rol); ?></span></p>
        </div>

        <div class="warning">
            ⚠ Por seguridad, te recomendamos cambiar tu contraseña después de iniciar sesión por primera vez.
        </div>
    </div>
    <div class="footer">
        Sistema de Seguimiento SENA — No respondas este correo
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/emails/bienvenida_usuario.blade.php ENDPATH**/ ?>