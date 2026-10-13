<?php
    $current = app()->getLocale();
    $centered = $centered ?? false;
?>

<div
    style="display: flex; align-items: center; gap: 0.25rem; <?php echo e($centered ? 'justify-content: center; margin-top: 1rem;' : 'margin-inline-end: 0.5rem;'); ?>"
    aria-label="<?php echo e(__('admin.language')); ?>"
>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = config('localization.supported'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <a
            href="<?php echo e(route('locale.switch', $code)); ?>"
            hreflang="<?php echo e($code); ?>"
            <?php if($code === $current): ?> aria-current="true" <?php endif; ?>
            style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em; padding: 0.25rem 0.5rem; border-radius: 0.375rem; text-decoration: none; <?php echo e($code === $current ? 'background-color: #8B4513; color: #fff;' : 'color: #9ca3af;'); ?>"
        ><?php echo e($label); ?></a>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/filament/locale-switcher.blade.php ENDPATH**/ ?>