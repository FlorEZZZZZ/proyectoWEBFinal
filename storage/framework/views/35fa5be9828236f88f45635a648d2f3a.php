

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2>Asignar permisos a <?php echo e($usuario->name); ?></h2>

    <form action="<?php echo e(route('usuarios.updatePermissions', $usuario->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <label><input type="checkbox" name="permissions[]" value="usuarios.index"
        <?php echo e($usuario->permissions->contains('view', 'usuarios.index') ? 'checked' : ''); ?>> Usuarios</label>

    <label><input type="checkbox" name="permissions[]" value="rolesadministrativos.index"
        <?php echo e($usuario->permissions->contains('view', 'rolesadministrativos.index') ? 'checked' : ''); ?>> Roles Administrativos</label>

    <label><input type="checkbox" name="permissions[]" value="aprendices.index"
        <?php echo e($usuario->permissions->contains('view', 'aprendices.index') ? 'checked' : ''); ?>> Aprendices</label>

    <button type="submit">Guardar permisos</button>
</form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/Usuarios/permisos.blade.php ENDPATH**/ ?>