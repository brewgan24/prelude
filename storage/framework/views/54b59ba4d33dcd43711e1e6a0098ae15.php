<?php
    $locales = array_keys(config('localization.supported'));
    $current = app()->getLocale();
    $next = $locales[(array_search($current, $locales, true) + 1) % count($locales)];
?>


<a
    href="<?php echo e(route('locale.switch', $next)); ?>"
    hreflang="<?php echo e($next); ?>"
    <?php echo e($attributes->merge(['class' => 'locale-toggle'])); ?>

    aria-label="<?php echo e(__('menu.switch_language')); ?>"
    title="<?php echo e(__('menu.switch_language')); ?>"
    onclick="window.preludeRememberBook && window.preludeRememberBook()"
><?php echo e(config('localization.supported')[$current] ?? strtoupper($current)); ?></a>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/components/public/locale-switcher.blade.php ENDPATH**/ ?>