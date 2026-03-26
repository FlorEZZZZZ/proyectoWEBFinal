<?php $__env->startSection('title', 'Listado de Instructores'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Instructores</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            <a href="<?php echo e(route('instructores.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Instructor
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Documento</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Teléfono</th>
                        <th>Correo Institucional</th>
                        <th>Tipo Documento</th>
                        <th>EPS</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $instructores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $instructor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($instructor->NIS); ?></td>
                            <td><?php echo e($instructor->NumDoc); ?></td>
                            <td><?php echo e($instructor->Nombres); ?></td>
                            <td><?php echo e($instructor->Apellidos); ?></td>
                            <td><?php echo e($instructor->Telefono); ?></td>
                            <td><?php echo e($instructor->CorreoInstitucional); ?></td>
                            <td><?php echo e($instructor->tiposdocumento->Denominacion ?? 'N/A'); ?></td>
                            <td><?php echo e($instructor->eps->Denominacion ?? 'N/A'); ?></td>
                            <td>
                                <a href="<?php echo e(route('instructores.show', $instructor->NIS)); ?>" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo e(route('instructores.edit', $instructor->NIS)); ?>" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('instructores.destroy', $instructor->NIS)); ?>" method="POST"
                                    style="display: inline;" class="form-eliminar">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center">No hay instructores registrados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="mt-3 d-flex justify-content-center">
                <?php echo e($instructores->links()); ?>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('sweetalert::alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.form-eliminar').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "El instructor será eliminado del sistema.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Seguimiento_v2\resources\views/Instructores/index.blade.php ENDPATH**/ ?>