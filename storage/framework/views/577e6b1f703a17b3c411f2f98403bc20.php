<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['currentTab' => 'food']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['currentTab' => 'food']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>


<div <?php echo e($attributes->merge(['class' => 'page-toggles'])); ?> @click.stop>
    <div class="toggle-container">
        <button type="button" @click="$dispatch('menu-tab', 'drink')" :class="{ 'active': activeTab === 'drink', 'is-loading': pendingTab === 'drink' }" class="toggle-btn" aria-label="<?php echo e(__('menu.drink')); ?>" title="<?php echo e(__('menu.drink')); ?>">
            
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 0 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
        </button>
        <button type="button" @click="$dispatch('menu-tab', 'food')" :class="{ 'active': activeTab === 'food', 'is-loading': pendingTab === 'food' }" class="toggle-btn" aria-label="<?php echo e(__('menu.food')); ?>" title="<?php echo e(__('menu.food')); ?>">
            
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/></svg>
        </button>
    </div>
</div>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/components/public/menu-toggles.blade.php ENDPATH**/ ?>