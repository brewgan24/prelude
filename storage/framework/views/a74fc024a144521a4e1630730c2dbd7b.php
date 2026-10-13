<?php
    /** @var bool $priceColumns  Render prices as aligned columns under a shared label header. */
    $priceColumns = $priceColumns ?? false;
    $prices = $item->displayPrices();
    $priceDisplay = $item->formatted_price;
    $hasAR = !empty($item->glb_asset);
    $nutritionData = $item->displayNutrients();
    $recoLabel = match ($item->is_recommended) {
        'chef_recommendation' => __('menu.chef_pick'),
        'member_choice' => __('menu.member_choice'),
        default => null,
    };
    $badgesData = $item->dietaryBadges->map(fn ($b) => [
        'code' => $b->code,
        'name' => $b->name,
        // Semua teks mengikuti warna halaman (emas di halaman gelap, gelap di halaman emas).
        'color' => ($surface ?? 'dark') === 'gold' ? '#1A1512' : '#D4AF37',
    ])->values();
?>

<div class="cursor-pointer group menu-item <?php echo e($item->is_available ? '' : 'is-soldout'); ?>"
     @click="openModal({
         name: <?php echo \Illuminate\Support\Js::from($item->localized_name)->toHtml() ?>,
         price: <?php echo \Illuminate\Support\Js::from($priceDisplay)->toHtml() ?>,
         prices: <?php echo \Illuminate\Support\Js::from($prices)->toHtml() ?>,
         addons: <?php echo \Illuminate\Support\Js::from($addons ?? [])->toHtml() ?>,
         available: <?php echo e($item->is_available ? 'true' : 'false'); ?>,
         desc: <?php echo \Illuminate\Support\Js::from($item->localized_description ?? '')->toHtml() ?>,
         hasAR: <?php echo e($hasAR ? 'true' : 'false'); ?>,
         glb: <?php echo \Illuminate\Support\Js::from($item->glb_asset)->toHtml() ?>,
         usdz: <?php echo \Illuminate\Support\Js::from($item->usdz_asset)->toHtml() ?>,
         nutrition: <?php echo \Illuminate\Support\Js::from($nutritionData)->toHtml() ?>,
         recommended: <?php echo \Illuminate\Support\Js::from($recoLabel)->toHtml() ?>,
         badges: <?php echo \Illuminate\Support\Js::from($badgesData)->toHtml() ?>,
         surface: <?php echo \Illuminate\Support\Js::from($surface ?? 'dark')->toHtml() ?>
     })">
     <div class="flex items-baseline w-full item-main">
        <span class="gold-glow text-[0.75rem] lg:text-sm font-bold group-hover:brightness-125 transition">
            <?php echo e($item->localized_name); ?>

        </span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->is_available): ?>
            <div class="dotted-leader group-hover:border-[var(--line)]"></div>
        <?php else: ?>
            <div class="dotted-leader leader-with-status group-hover:border-[var(--line)]">
                <span class="stock-badge is-soldout"><?php echo e(__('menu.sold_out')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($priceColumns): ?>
            
            <span class="item-price price-cols text-[0.8rem] lg:text-sm font-bold text-[var(--ink)]">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $prices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $price): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <span class="gold-glow" title="<?php echo e($price['label']); ?>"><?php echo e($price['formatted']); ?></span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </span>
        <?php elseif(count($prices) > 1): ?>
            
            <span class="item-price price-stack text-[0.8rem] lg:text-sm font-bold text-[var(--ink)]">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $prices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $price): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <span class="price-stack-cell">
                        <span class="price-stack-label"><?php echo e($price['label']); ?></span>
                        <span class="gold-glow"><?php echo e($price['formatted']); ?></span>
                    </span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </span>
        <?php else: ?>
            <span class="item-price gold-glow text-[0.8rem] lg:text-sm font-bold whitespace-nowrap"><?php echo e($priceDisplay); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recoLabel || $badgesData->isNotEmpty()): ?>
        <div class="flex flex-wrap items-center gap-1 mt-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recoLabel): ?>
                <span class="reco-badge">★ <?php echo e($recoLabel); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $badgesData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <span class="diet-badge" style="color: <?php echo e($badge['color']); ?>" title="<?php echo e($badge['name']); ?>"><?php echo e($badge['code']); ?></span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/livewire/public/menu/partials/item.blade.php ENDPATH**/ ?>