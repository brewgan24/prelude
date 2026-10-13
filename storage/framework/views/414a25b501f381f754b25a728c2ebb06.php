<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="meshopt-decoder" content="<?php echo e(asset('vendor/meshopt/meshopt_decoder.js')); ?>">

    <title><?php echo e($title ?? __('menu.page_title')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/public.css', 'resources/js/public.js']); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="<?php echo e(asset('images/backgrounds/background1iy.jpg')); ?>">
    <link rel="preload" as="image" href="<?php echo e(asset('images/branding/bwork-white.png')); ?>">

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body>
    <div class="mobile-container text-[var(--ink)]">
        <?php echo e($slot); ?>

    </div>

    <?php if (isset($component)) { $__componentOriginala9c3fde89c13e2cdc62f9d1093a93acf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9c3fde89c13e2cdc62f9d1093a93acf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.locale-switcher','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.locale-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9c3fde89c13e2cdc62f9d1093a93acf)): ?>
<?php $attributes = $__attributesOriginala9c3fde89c13e2cdc62f9d1093a93acf; ?>
<?php unset($__attributesOriginala9c3fde89c13e2cdc62f9d1093a93acf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9c3fde89c13e2cdc62f9d1093a93acf)): ?>
<?php $component = $__componentOriginala9c3fde89c13e2cdc62f9d1093a93acf; ?>
<?php unset($__componentOriginala9c3fde89c13e2cdc62f9d1093a93acf); ?>
<?php endif; ?>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scriptConfig(); ?>

</body>
</html>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/layouts/public.blade.php ENDPATH**/ ?>