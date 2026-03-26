<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3c8dbc; color: white; padding: 20px; border-radius: 6px 6px 0 0; }
        .body { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
        .footer { background: #eee; padding: 15px; text-align: center; font-size: 12px;
                  border-radius: 0 0 6px 6px; color: #999; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0"><?php echo e(config('app.name')); ?></h2>
    </div>
    <div class="body">
        <?php echo nl2br(e($cuerpo)); ?>

    </div>
    <div class="footer">
        Este correo fue enviado desde el Sistema de Seguimiento SENA
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/emails/correo_manual.blade.php ENDPATH**/ ?>