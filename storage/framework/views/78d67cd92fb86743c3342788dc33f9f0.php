<div class="card">
    <a href="<?php echo e(route('products.show', $product)); ?>"><div class="product-img"><?php echo e($product->image ?? '⚡'); ?></div></a>
    <p class="muted"><?php echo e($product->brand); ?> · <?php echo e($product->category->name); ?></p>
    <h3><a href="<?php echo e(route('products.show', $product)); ?>"><?php echo e($product->name); ?></a></h3>
    <p class="muted"><?php echo e($product->short_description); ?></p>
    <div class="row"><div><span class="price"><?php echo e(number_format($product->price,2)); ?> лв.</span><?php if($product->old_price): ?><span class="old"><?php echo e(number_format($product->old_price,2)); ?></span><?php endif; ?></div></div>
    <form method="post" action="<?php echo e(route('cart.store', $product)); ?>"><?php echo csrf_field(); ?><button class="btn" style="width:100%;margin-top:14px">Добави в количката</button></form>
</div>
<?php /**PATH C:\Users\User\Desktop\TechMarket\resources\views/store/_product-card.blade.php ENDPATH**/ ?>