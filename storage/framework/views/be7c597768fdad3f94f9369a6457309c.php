<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #d9534f; color: white; padding: 20px; border-radius: 6px 6px 0 0; }
        .body { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
        .datos { background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 20px; margin: 15px 0; }
        .datos p { margin: 8px 0; }
        .label { font-weight: bold; color: #555; min-width: 120px; display: inline-block; }
        .value { font-family: monospace; background: #f0f0f0; padding: 2px 8px; border-radius: 3px; }
        .footer { background: #eee; padding: 15px; text-align: center;
                  font-size: 12px; border-radius: 0 0 6px 6px; color: #999; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0">🔔 Nuevo Usuario Registrado</h2>
    </div>
    <div class="body">
        <p>Se ha creado un nuevo usuario en el sistema:</p>

        <div class="datos">
            <p><span class="label">Nombre:</span> <span class="value"><?php echo e($nombre); ?></span></p>
            <p><span class="label">Correo:</span> <span class="value"><?php echo e($email); ?></span></p>
            <p><span class="label">Contraseña:</span> <span class="value"><?php echo e($password); ?></span></p>
            <p><span class="label">Rol:</span> <span class="value"><?php echo e($rol); ?></span></p>
            <p><span class="label">Fecha:</span> <span class="value"><?php echo e(now()->format('d/m/Y H:i:s')); ?></span></p>
        </div>
    </div>
    <div class="footer">
        Sistema de Seguimiento SENA — Notificación automática
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/emails/notificacion_nuevo_usuario.blade.php ENDPATH**/ ?>