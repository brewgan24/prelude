<div>
    <style>
        /* 1. App Shell Container — no !important, let layout desktop queries override */
        .is-detail {
            max-width: 430px;
            width: 100%;
            margin: 40px auto;
            background: var(--page-bg);
            min-height: calc(100vh - 80px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 0;
            box-sizing: border-box;
            position: relative;
        }

        @media (max-width: 450px) {
            .is-detail {
                margin: 0 auto;
                min-height: 100vh;
                border-radius: 0;
                box-shadow: none;
            }
        }

        /* 2. Detail page overrides (prefix .is-detail to beat layout's 0,1,0 specificity) */
        .is-detail .prelude-detail-back {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 24px 24px 16px;
            background: transparent;
        }

        .is-detail .prelude-back-btn {
            text-decoration: none;
            color: var(--muted);
            font-size: 18px;
        }

        .is-detail .prelude-detail-back-title {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            color: var(--muted);
            text-transform: uppercase;
        }

        /* 3. 3D Viewer Wrapper */
        .model-viewer-wrapper {
            width: 100%;
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
        }

        .model-viewer-wrapper > * {
            width: 100%;
            height: 100%;
            display: block;
        }

        /* 4. Product Info */
        .is-detail .prelude-prod-info {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .is-detail .prelude-prod-category {
            font-family: sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--muted);
            text-transform: uppercase;
        }

        .is-detail .prelude-prod-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 42px;
            font-weight: 700;
            color: var(--ink);
            margin: 0;
            line-height: 1.1;
            letter-spacing: -0.5px;
        }

        .is-detail .prelude-prod-price {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 8px;
        }

        .is-detail .prelude-prod-prices {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 8px;
        }

        .is-detail .prelude-prod-prices .prelude-prod-price {
            margin-bottom: 0;
            line-height: 1.1;
        }

        .is-detail .prelude-prod-price-label {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .is-detail .prelude-prod-addons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .is-detail .prelude-addon-chip {
            font-size: 13px;
            padding: 4px 12px;
            border-radius: 9999px;
            border: 1px solid var(--line);
            color: var(--ink);
        }

        .is-detail .prelude-addon-chip b {
            color: var(--ink);
        }

        .is-detail .prelude-prod-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .is-detail .prelude-badge {
            border-radius: 6px;
            font-weight: 600;
            font-size: 12px;
            padding: 6px 12px;
        }

        .is-detail .prelude-prod-desc {
            font-family: sans-serif;
            font-size: 16px;
            color: var(--muted);
            line-height: 1.6;
            margin-top: 4px;
        }

        /* 5. Nutrition Grid */
        .is-detail .prelude-nutrition-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            padding: 0 24px 24px;
        }

        .is-detail .prelude-nutr-card {
            flex: 1 1 calc(33.333% - 12px);
            min-width: 90px;
            background-color: var(--card);
            border-radius: 12px;
            padding: 24px 8px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .is-detail .prelude-nutr-val {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--ink);
            display: flex;
            align-items: baseline;
            gap: 4px;
            line-height: 1;
        }

        .is-detail .prelude-nutr-unit {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .is-detail .prelude-nutr-lbl {
            font-family: sans-serif;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-top: 8px;
        }

        /* 6. AR Button */
        .prelude-ar-btn-container {
            padding: 0 24px 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            box-sizing: border-box;
        }

        .prelude-ar-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 340px;
            margin: 0 auto;
            background-color: var(--toggle-active-bg);
            color: var(--toggle-active-ink);
            font-weight: 600;
            font-size: 16px;
            padding: 16px 24px;
            border-radius: 30px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
            font-family: 'Inter', sans-serif;
        }

        .prelude-ar-btn:hover:not(:disabled) {
            filter: brightness(1.1);
        }
        .prelude-ar-btn:active:not(:disabled) {
            transform: scale(0.98);
        }
        .prelude-ar-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* 6b. Progress Bar di bawah AR Button */
        .prelude-ar-progress-container {
            padding: 0 24px 32px;
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            margin-top: -20px;
        }

        .prelude-ar-progress-track {
            width: 100%;
            max-width: 340px;
            height: 4px;
            background-color: var(--divider);
            border-radius: 4px;
            overflow: hidden;
        }

        .prelude-ar-progress-fill {
            height: 100%;
            width: 0%;
            background: var(--gold-gradient);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .prelude-ar-progress-text {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* 7. Footer */
        .is-detail .prelude-price-footer {
            padding: 24px;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
            text-align: left;
            background-color: var(--card);
            border-top: 1px solid var(--divider);
            margin-top: auto;
        }

        /* 8. AR Popup */
        .ar-popup-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
            backdrop-filter: blur(4px);
        }

        .ar-popup-overlay.show {
            display: flex;
            opacity: 1;
        }

        .ar-popup-box {
            background: var(--page-bg);
            color: var(--gold);
            padding: 32px 24px;
            border-radius: 20px;
            text-align: center;
            max-width: 320px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transform: translateY(30px);
            transition: transform 0.3s ease;
        }

        .ar-popup-overlay.show .ar-popup-box {
            transform: translateY(0);
        }

        .ar-popup-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 12px;
        }

        .ar-popup-desc {
            font-family: sans-serif;
            font-size: 14px;
            color: var(--muted);
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .ar-popup-close-btn {
            background-color: var(--toggle-active-bg);
            color: var(--toggle-active-ink);
            border: none;
            padding: 14px 24px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.2s;
        }

        .ar-popup-close-btn:hover {
            filter: brightness(1.1);
        }
    </style>

    <?php if (isset($component)) { $__componentOriginal85ff0f9ec5a19e06a7084a05f58ea58d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal85ff0f9ec5a19e06a7084a05f58ea58d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.app-shell','data' => ['class' => 'is-detail surface-'.e($surface).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.app-shell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'is-detail surface-'.e($surface).'']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


        
        <div class="prelude-detail-back">
            <a
                href="<?php echo e(route('public.menu.index')); ?>"
                class="prelude-back-btn"
                wire:navigate
                aria-label="<?php echo e(__('menu.back_to_menu')); ?>"
            >←</a>
            <div class="prelude-detail-back-title"><?php echo e(__('menu.menu_detail')); ?></div>
        </div>

        
        <div class="model-viewer-wrapper" wire:ignore>
            <?php if (isset($component)) { $__componentOriginal9ac4f68c06012b85332ae7cb78477f1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac4f68c06012b85332ae7cb78477f1e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.model-viewer','data' => ['item' => $menuItem]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.model-viewer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($menuItem)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac4f68c06012b85332ae7cb78477f1e)): ?>
<?php $attributes = $__attributesOriginal9ac4f68c06012b85332ae7cb78477f1e; ?>
<?php unset($__attributesOriginal9ac4f68c06012b85332ae7cb78477f1e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac4f68c06012b85332ae7cb78477f1e)): ?>
<?php $component = $__componentOriginal9ac4f68c06012b85332ae7cb78477f1e; ?>
<?php unset($__componentOriginal9ac4f68c06012b85332ae7cb78477f1e); ?>
<?php endif; ?>
        </div>

        
        <div class="prelude-prod-info">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menuItem->category): ?>
                <div class="prelude-prod-category"><?php echo e($menuItem->category->localized_name); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <h1 class="prelude-prod-name">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menuItem->is_recommended === 'member_choice'): ?>
                    <span class="gold-glow" style="font-size: 24px;" title="<?php echo e(__('menu.member_choice')); ?>">★</span>
                <?php elseif($menuItem->is_recommended === 'chef_recommendation'): ?>
                    <span class="gold-glow" style="font-size: 24px;" title="<?php echo e(__('menu.chef_pick')); ?>">✦</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="gold-glow"><?php echo e($menuItem->localized_name); ?></span>
            </h1>

            <?php $detailPrices = $menuItem->displayPrices(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($detailPrices) > 1): ?>
                <div class="prelude-prod-prices">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $detailPrices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $price): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div>
                            <span class="prelude-prod-price-label"><?php echo e($price['label'] ?? '—'); ?></span>
                            <span class="prelude-prod-price gold-glow"><?php echo e($price['formatted']); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="prelude-prod-price"><span class="gold-glow"><?php echo e($menuItem->formatted_price); ?></span></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php $detailAddons = $menuItem->category?->displayAddons() ?? []; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($detailAddons)): ?>
                <div class="prelude-prod-addons">
                    <span class="prelude-prod-price-label"><?php echo e(__('menu.addons')); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $detailAddons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <span class="prelude-addon-chip"><?php echo e($addon['label']); ?> <b><?php echo e($addon['formatted']); ?></b></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menuItem->dietaryBadges->isNotEmpty()): ?>
                <div class="prelude-prod-badges">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $menuItem->dietaryBadges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <span
                            class="prelude-badge"
                            style="background: var(--toggle-bg); color: var(--ink); border: 1px solid var(--line);"
                        ><?php echo e($badge->code); ?> <?php echo e($badge->name); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menuItem->localized_description): ?>
                <div class="prelude-prod-desc"><?php echo e($menuItem->localized_description); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <?php $nutrients = $menuItem->displayNutrients(); ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($nutrients)): ?>
            <div class="prelude-nutrition-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nutrients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nutrient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="prelude-nutr-card">
                        <div class="prelude-nutr-val">
                            <?php echo e($nutrient['value']); ?><span class="prelude-nutr-unit"><?php echo e($nutrient['unit']); ?></span>
                        </div>
                        <div class="prelude-nutr-lbl"><?php echo e($nutrient['label']); ?></div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($menuItem->has_3d_assets): ?>
            <div class="prelude-ar-btn-container">
                <button
                    id="arActionBtn"
                    type="button"
                    class="prelude-ar-btn"
                    onclick="checkAndOpenAR()"
                    disabled
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 12px;">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                    <?php echo e(__('menu.loading')); ?>

                </button>
            </div>

            
            <div id="arProgressContainer" class="prelude-ar-progress-container">
                <div class="prelude-ar-progress-track">
                    <div id="arProgressBar" class="prelude-ar-progress-fill"></div>
                </div>
                <span id="arProgressText" class="prelude-ar-progress-text"><?php echo e(__('menu.loading_3d')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <div class="prelude-price-footer">
            <?php echo e(__('menu.price_note')); ?><br>
            <?php echo e(__('menu.dietary_note')); ?>

        </div>

        
        <div id="arCustomPopup" class="ar-popup-overlay">
            <div class="ar-popup-box">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 16px;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div class="ar-popup-title"><?php echo e(__('menu.ar_not_supported')); ?></div>
                <div class="ar-popup-desc">
                    <?php echo e(__('menu.ar_not_supported_desc')); ?>

                </div>
                <button type="button" class="ar-popup-close-btn" onclick="closeArPopup()"><?php echo e(__('menu.ok')); ?></button>
            </div>
        </div>

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal85ff0f9ec5a19e06a7084a05f58ea58d)): ?>
<?php $attributes = $__attributesOriginal85ff0f9ec5a19e06a7084a05f58ea58d; ?>
<?php unset($__attributesOriginal85ff0f9ec5a19e06a7084a05f58ea58d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal85ff0f9ec5a19e06a7084a05f58ea58d)): ?>
<?php $component = $__componentOriginal85ff0f9ec5a19e06a7084a05f58ea58d; ?>
<?php unset($__componentOriginal85ff0f9ec5a19e06a7084a05f58ea58d); ?>
<?php endif; ?>

    
    <script>
        var arI18n = <?php echo \Illuminate\Support\Js::from([
            'loading' => __('menu.loading'),
            'loading3d' => __('menu.loading_3d'),
            'loadingComplete' => __('menu.loading_complete'),
            'viewInAr' => __('menu.view_in_ar'),
            'modelError' => __('menu.model_error'),
            'modelFailed' => __('menu.model_failed'),
            'arNotAvailable' => __('menu.ar_not_available'),
            'arNoIosModel' => __('menu.ar_no_ios_model'),
            'arNotSupported' => __('menu.ar_not_supported'),
            'arNotSupportedDesc' => __('menu.ar_not_supported_desc'),
        ])->toHtml() ?>;

        (function () {
            var viewer = document.querySelector('model-viewer');
            var arBtn = document.getElementById('arActionBtn');
            var container = document.getElementById('arProgressContainer');
            var bar = document.getElementById('arProgressBar');
            var text = document.getElementById('arProgressText');

            if (!viewer || !arBtn || !container) return;

            arBtn.disabled = true;
            arBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 12px;"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg> ' + arI18n.loading;
            bar.style.width = '0%';
            container.style.display = 'flex';
            text.textContent = arI18n.loading3d;

            viewer.addEventListener('progress', function (e) {
                var pct = Math.round(e.detail.totalProgress * 100);
                if (pct < 100) {
                    container.style.display = 'flex';
                    bar.style.width = pct + '%';
                    text.textContent = arI18n.loading3d + ' ' + pct + '%';
                } else {
                    bar.style.width = '100%';
                    text.textContent = arI18n.loadingComplete;
                    setTimeout(function () { container.style.display = 'none'; }, 600);
                }
            });

            viewer.addEventListener('load', function () {
                arBtn.disabled = false;
                arBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 12px;"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg> ' + arI18n.viewInAr;
                if (bar) bar.style.width = '100%';
                if (container) {
                    text.textContent = arI18n.loadingComplete;
                    setTimeout(function () { container.style.display = 'none'; }, 400);
                }
            });

            // AR session failed to start (e.g. ARCore / Scene Viewer missing)
            viewer.addEventListener('ar-status', function (e) {
                if (e.detail && e.detail.status === 'failed') showArPopup();
            });

            viewer.addEventListener('error', function () {
                arBtn.disabled = true;
                arBtn.textContent = arI18n.modelError;
                if (text) text.textContent = arI18n.modelFailed;
                if (container) {
                    setTimeout(function () { container.style.display = 'none'; }, 2000);
                }
            });
        })();

        function checkAndOpenAR() {
            var viewer = document.querySelector('model-viewer');
            if (!viewer) return;

            var isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent)
                || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1); // iPadOS

            if (viewer.canActivateAR) {
                viewer.activateAR();
            } else if (isIOS && !viewer.getAttribute('ios-src')) {
                showArPopup(arI18n.arNotAvailable, arI18n.arNoIosModel);
            } else {
                showArPopup();
            }
        }

        function showArPopup(title, message) {
            var popup = document.getElementById('arCustomPopup');
            popup.querySelector('.ar-popup-title').textContent = title || arI18n.arNotSupported;
            popup.querySelector('.ar-popup-desc').textContent = message || arI18n.arNotSupportedDesc;
            popup.style.display = 'flex';
            setTimeout(function () { popup.classList.add('show'); }, 10);
        }

        function closeArPopup() {
            var popup = document.getElementById('arCustomPopup');
            popup.classList.remove('show');
            setTimeout(function () { popup.style.display = 'none'; }, 300);
        }
    </script>
</div>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/livewire/public/menu/show.blade.php ENDPATH**/ ?>