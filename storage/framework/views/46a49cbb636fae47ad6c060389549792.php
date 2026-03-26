

<?php $__env->startSection('title', 'Editar Usuario'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Editar Usuario</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Modificar datos del usuario</h3>
    </div>

    <div class="card-body">

        <form action="<?php echo e(route('usuarios.update', $usuario->id)); ?>" method="POST">

            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" class="form-control" value="<?php echo e($usuario->name); ?>" disabled>
            </div>

            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" value="<?php echo e($usuario->email); ?>" class="form-control" required>
            </div>

            <hr>

            <h5>Cambiar contraseña (opcional)</h5>

            <div class="form-group">
                <label>Nueva contraseña</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group">
                <label>Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar Cambios
            </button>

            <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/Usuarios/edit.blade.php ENDPATH**/ ?>