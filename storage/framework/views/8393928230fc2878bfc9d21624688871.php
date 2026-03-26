<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #d9534f; color: white; padding: 20px; border-radius: 6px 6px 0 0; }
        .body { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
        .badge { display: inline-block; background: #3c8dbc; color: white;
                 padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .footer { background: #eee; padding: 15px; text-align: center; font-size: 12px;
                  border-radius: 0 0 6px 6px; color: #999; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0">⚠ Notificación del Sistema</h2>
    </div>
    <div class="body">
        <p><span class="badge"><?php echo e($modulo); ?></span></p>
        <h3><?php echo e($titulo); ?></h3>
        <p><?php echo e($mensaje); ?></p>
        <hr>
        <small>Generado el <?php echo e(now()->format('d/m/Y H:i:s')); ?></small>
    </div>
    <div class="footer">
        Sistema de Seguimiento SENA — Notificación automática
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/emails/notificacion_admin.blade.php ENDPATH**/ ?>