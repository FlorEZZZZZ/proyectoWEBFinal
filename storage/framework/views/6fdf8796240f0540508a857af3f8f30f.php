<div class="sidebar bg-light p-3">
    <ul class="list-unstyled">
        <?php if(auth()->user()->permissions->contains('view', 'usuarios.index')): ?>
            <li><a href="<?php echo e(route('usuarios.index')); ?>">Usuarios</a></li>
        <?php endif; ?>

        <?php if(auth()->user()->permissions->contains('view', 'rolesadministrativos.index')): ?>
            <li><a href="<?php echo e(route('rolesadministrativos.index')); ?>">Roles Administrativos</a></li>
        <?php endif; ?>

        <?php if(auth()->user()->permissions->contains('view', 'aprendices.index')): ?>
            <li><a href="<?php echo e(route('aprendices.index')); ?>">Aprendices</a></li>
        <?php endif; ?>
    </ul>
</div><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>