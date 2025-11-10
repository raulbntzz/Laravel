

<?php $__env->startSection('title', 'Detalle de Categoría'); ?>
<?php $__env->startSection('header', 'Detalle de Categoría'); ?>

<?php $__env->startSection('content'); ?>
  <a href="<?php echo e(route('categorias-rbm.index')); ?>">← Volver al listado</a>

  <div class="detalle">
    <h2><strong>Nombre:</strong><?php echo e($categoria->nombre); ?></h2>
    <p><strong>ID:</strong> <?php echo e($categoria->id); ?></p>
    <p><strong>Descripción:</strong> <?php echo e($categoria->descripcion); ?></p>
    <p><strong>Stock:</strong> <?php echo e($categoria->stock); ?></p>
    <p><strong>Precio:</strong> <?php echo e($categoria->precio); ?> €</p>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app_rbm', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\ExamenLaravel_RBM\resources\views/show.blade.php ENDPATH**/ ?>