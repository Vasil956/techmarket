<?php $__env->startSection('title','Продукти'); ?>

<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="container">
        <h1>Продукти</h1>

        <form class="filters">
            <input
                class="input"
                style="max-width:320px"
                name="q"
                placeholder="Търси продукт или марка"
                value="<?php echo e(request('q')); ?>"
            >

            <select style="max-width:260px" name="category">
                <option value="">Всички категории</option>

                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option
                        value="<?php echo e($category->slug); ?>"
                        <?php if(request('category') === $category->slug): echo 'selected'; endif; ?>
                    >
                        <?php echo e($category->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button class="btn">Филтрирай</button>
        </form>

        <div class="grid cards">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('store._product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card">Няма намерени продукти.</div>
            <?php endif; ?>
        </div>

        <?php if($products->hasPages()): ?>
            <div class="pager">
                <?php if($products->onFirstPage()): ?>
                    <span class="pager-btn disabled">‹ Previous</span>
                <?php else: ?>
                    <a class="pager-btn" href="<?php echo e($products->previousPageUrl()); ?>" rel="prev">
                        ‹ Previous
                    </a>
                <?php endif; ?>

                <span class="pager-info">
                    Страница <?php echo e($products->currentPage()); ?> от <?php echo e($products->lastPage()); ?>

                </span>

                <?php if($products->hasMorePages()): ?>
                    <a class="pager-btn" href="<?php echo e($products->nextPageUrl()); ?>" rel="next">
                        Next ›
                    </a>
                <?php else: ?>
                    <span class="pager-btn disabled">Next ›</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\TechMarket\resources\views/store/products.blade.php ENDPATH**/ ?>