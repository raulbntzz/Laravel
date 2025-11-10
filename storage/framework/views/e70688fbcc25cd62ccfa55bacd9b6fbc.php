

<?php $__env->startSection('title', 'Listado de categorías'); ?>
<?php $__env->startSection('header', 'Listado de categorías'); ?>

<?php $__env->startSection('content'); ?>
  <?php if(session('status')): ?>
    <p style="color: green"><?php echo e(session('status')); ?></p>
  <?php endif; ?>

  <form method="POST" action="<?php echo e(route('categorias-rbm.store')); ?>">
    <?php echo csrf_field(); ?>
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="descripcion" placeholder="Descripción" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <input type="number" step="0.1" name="precio" placeholder="Precio" required>
    <button type="submit">Crear categoría</button>
  </form>

  <h2>Listado</h2>
  <ul>
    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li>
        <strong> ID: </strong><?php echo e($cat->id); ?> -
        <strong> Nombre: </strong><?php echo e($cat->nombre); ?> -
        <strong> Stock: </strong> <?php echo e($cat->stock); ?> -
        <strong> Precio: </strong> <?php echo e($cat->precio); ?>

        <a href="<?php echo e(route('categorias-rbm.show', $cat->id)); ?>" class="btn btn-primary btn-sm">Ver Detalle</a>
      </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </ul>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app_rbm', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\laravel\ExamenLaravel_RBM\resources\views/index.blade.php ENDPATH**/ ?>