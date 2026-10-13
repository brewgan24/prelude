    <div x-data="menuBook(<?php echo \Illuminate\Support\Js::from([
        'currentTab' => $currentTab,
        'page' => $page,
        'messages' => [
            'arNotAvailable' => __('menu.ar_not_available'),
            'arNoIosModel' => __('menu.ar_no_ios_model'),
            'arNotSupported' => __('menu.ar_not_supported'),
            'arNotSupportedDesc' => __('menu.ar_not_supported_desc'),
        ],
    ])->toHtml() ?>)"
    @keydown.window.arrow-right="if (view === 'menu') goPage(1)"
    @keydown.window.arrow-left="if (view === 'menu') goPage(-1)"
    @menu-tab.stop="changeTab($event.detail)"
     @keydown.window.escape="if (arAlert.open) closeArAlert(); else if (modalOpen) closeModal()"
     :style="bookStyle()"
     class="h-full w-full relative">

    
    <div class="brand-logo" role="img" aria-label="Bwork">
        <img
            src="<?php echo e(asset('images/branding/bwork-white.svg')); ?>"
            alt=""
            width="801"
            height="160"
            class="brand-logo-image brand-logo-image--cover"
            :class="{ 'is-hidden': view !== 'cover' || bookState === 'closing' }"
        >
        <img
            src="<?php echo e(asset('images/branding/bwork-white.png')); ?>"
            alt=""
            width="161"
            height="160"
            class="brand-logo-image brand-logo-image--open"
            :class="{ 'is-visible': view !== 'cover' || bookState === 'closing' }"
        >
    </div>

    
    <div x-show="view === 'cover' || bookState === 'opening'"
         :class="bookState ? 'is-animating' : ''"
         class="cover-layer absolute inset-0 z-10 prelude-shell h-full w-full">

        <div class="book-stage">
            <div class="page-wrap cover-wrap"
                 :class="{ 'book-opening': bookState === 'opening', 'book-closing': bookState === 'closing' }">
                <div class="binder-page surface-dark flex flex-col items-center justify-center cursor-pointer" @click="openBook()">
                    <div class="binder-rings">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 12; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?> <div class="ring"></div> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <div class="cover-branding text-center relative z-10 px-6">
                        <img
                            src="<?php echo e(asset('images/branding/prelude_logo.png')); ?>"
                            alt="Prelude"
                            width="953"
                            height="262"
                            class="cover-branding-logo"
                        >
                        <p class="cover-branding-subtitle"><?php echo e($menuDisplayTitle); ?></p>
                        <p class="text-[0.55rem] lg:text-xs text-[var(--muted)] mt-6 italic"><?php echo e(__('menu.tap_to_open')); ?></p>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal0c5686dc4950cf36bdc07f33082409a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0c5686dc4950cf36bdc07f33082409a5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.menu-toggles','data' => ['currentTab' => $currentTab,'class' => 'absolute bottom-6 left-0 right-0 justify-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.menu-toggles'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['current-tab' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentTab),'class' => 'absolute bottom-6 left-0 right-0 justify-center']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0c5686dc4950cf36bdc07f33082409a5)): ?>
<?php $attributes = $__attributesOriginal0c5686dc4950cf36bdc07f33082409a5; ?>
<?php unset($__attributesOriginal0c5686dc4950cf36bdc07f33082409a5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0c5686dc4950cf36bdc07f33082409a5)): ?>
<?php $component = $__componentOriginal0c5686dc4950cf36bdc07f33082409a5; ?>
<?php unset($__componentOriginal0c5686dc4950cf36bdc07f33082409a5); ?>
<?php endif; ?>
                    <div class="cover-shade" aria-hidden="true"></div>
                </div>

                 
                 <div class="side-tabs no-scrollbar">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $menuCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuTab => $tabCategories): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div x-cloak x-show="activeTab === '<?php echo e($menuTab); ?>'">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tabCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button type="button" @click.stop="openBook(<?php echo e($loop->index + 1); ?>)"
                                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'cover-tab-'.e($menuTab).'-'.e($category->id).''; ?>wire:key="cover-tab-<?php echo e($menuTab); ?>-<?php echo e($category->id); ?>"
                                        class="tab" title="<?php echo e($category->localized_name); ?>">
                                    <span class="tab-icon">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->icon_url): ?>
                                            <img src="<?php echo e($category->icon_url); ?>" alt="<?php echo e($category->localized_name); ?>" />
                                        <?php else: ?>
                                            <?php echo e(mb_substr(mb_strtoupper($category->localized_name), 0, 1)); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span class="tab-text"><?php echo e($category->localized_name); ?></span>
                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                 </div>
            </div>
        </div>
    </div>

    
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $menuCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuTab => $tabCategories): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php
        $pages = $tabCategories->isEmpty() ? collect([null]) : $tabCategories->values();
        $total = $pages->count();
    ?>
    <div x-cloak style="display: none;"
         x-show="(view === 'menu' || bookState === 'closing') && activeTab === '<?php echo e($menuTab); ?>'"
         @touchstart="onSwipeStart"
         @touchend="onSwipeEnd"
         :class="{ 'book-opening-under': bookState === 'opening', 'book-closing-under': bookState === 'closing' }"
         class="menu-layer absolute inset-0 z-0 prelude-shell h-full w-full"
         data-menu-tab="<?php echo e($menuTab); ?>">

        <div class="book-stage">
            <div class="book" x-ref="book" data-total="<?php echo e($total); ?>" :class="{ 'is-flipping': busy }">

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $p = $loop->iteration; ?>
                    <div class="book-left surface-<?php echo e(\App\Livewire\Public\Menu\Index::leftSurfaceForPage($p)); ?>"
                         data-left="<?php echo e($p); ?>"
                          <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'left-'.e($menuTab).'-'.e($category?->id ?? 'empty').''; ?>wire:key="left-<?php echo e($menuTab); ?>-<?php echo e($category?->id ?? 'empty'); ?>"
                         x-show="page === <?php echo e($p); ?>"
                         <?php if($p !== $page): ?> style="display: none;" <?php endif; ?>>
                        <button class="text-xs text-[var(--muted)] font-medium flex items-center gap-1.5 hover:text-[var(--ink)] transition-colors self-start" @click="closeBook()">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            <?php echo e(__('menu.back_to_cover')); ?>

                        </button>

                        <div class="book-left-branding flex-1 flex flex-col items-center justify-center text-center">
                            <p class="book-left-branding-title gold-glow font-serif font-bold tracking-[0.3em] uppercase">Prelude</p>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category): ?>
                                <div class="w-24 h-24 rounded-full bg-[var(--gold)] p-1.5 mb-5 shadow-[0_8px_24px_rgba(212,175,55,0.35)]">
                                    <div class="w-full h-full rounded-full bg-[var(--card)] overflow-hidden flex items-center justify-center font-serif text-3xl font-bold text-[var(--ink)]">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->icon_url): ?>
                                            <img src="<?php echo e($category->icon_url); ?>" alt="<?php echo e($category->localized_name); ?>" class="w-full h-full object-cover" loading="lazy" />
                                        <?php else: ?>
                                            <?php echo e(mb_substr(mb_strtoupper($category->localized_name), 0, 1)); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                <h2 class="gold-glow font-serif text-3xl font-bold tracking-wide uppercase"><?php echo e(mb_strtoupper($category->localized_name)); ?></h2>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->isMyob()): ?>
                                    <p class="font-serif italic text-sm text-[var(--muted)] mt-2"><?php echo e(__('menu.myob_full_name')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <p class="text-[0.65rem] tracking-[0.2em] text-[var(--muted)] uppercase mt-3"><?php echo e(__('menu.page_of', ['page' => $p, 'total' => $total])); ?></p>

                            <div class="flex items-center gap-3 mt-6">
                                <button type="button" class="page-nav" @click="goPage(-1)" <?php if($p <= 1): echo 'disabled'; endif; ?> aria-label="<?php echo e(__('menu.previous')); ?>">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button type="button" class="page-nav" @click="goPage(1)" <?php if($p >= $total): echo 'disabled'; endif; ?> aria-label="<?php echo e(__('menu.next')); ?>">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                    <?php if (isset($component)) { $__componentOriginal0c5686dc4950cf36bdc07f33082409a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0c5686dc4950cf36bdc07f33082409a5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.menu-toggles','data' => ['currentTab' => $menuTab,'class' => 'justify-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.menu-toggles'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['current-tab' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($menuTab),'class' => 'justify-center']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0c5686dc4950cf36bdc07f33082409a5)): ?>
<?php $attributes = $__attributesOriginal0c5686dc4950cf36bdc07f33082409a5; ?>
<?php unset($__attributesOriginal0c5686dc4950cf36bdc07f33082409a5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0c5686dc4950cf36bdc07f33082409a5)): ?>
<?php $component = $__componentOriginal0c5686dc4950cf36bdc07f33082409a5; ?>
<?php unset($__componentOriginal0c5686dc4950cf36bdc07f33082409a5); ?>
<?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                
                <div class="flip-layer" x-ref="flipLayer" wire:ignore aria-hidden="true"></div>

                
                <div class="page-wrap flip-target" x-ref="flipPage" :aria-busy="busy">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $p = $loop->iteration;
                            $surface = \App\Livewire\Public\Menu\Index::surfaceForPage($p);
                        ?>
                        <div class="binder-page surface-<?php echo e($surface); ?> pt-5 pb-2"
                             data-page="<?php echo e($p); ?>"
                              <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'page-'.e($menuTab).'-'.e($category?->id ?? 'empty').''; ?>wire:key="page-<?php echo e($menuTab); ?>-<?php echo e($category?->id ?? 'empty'); ?>"
                             x-show="page === <?php echo e($p); ?>"
                             <?php if($p !== $page): ?> style="display: none;" <?php endif; ?>>
                            <div class="binder-rings">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 12; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?> <div class="ring"></div> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>

                            
                            <div class="page-header px-6 pb-3 relative z-10">
                                <div class="flex items-center justify-between mb-4">
                                    <button class="text-[0.65rem] text-[var(--muted)] font-medium flex items-center gap-1.5 hover:text-[var(--ink)] transition-colors" @click="closeBook()">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                        <?php echo e(__('menu.cover')); ?>

                                    </button>
                                     <?php if (isset($component)) { $__componentOriginal0c5686dc4950cf36bdc07f33082409a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0c5686dc4950cf36bdc07f33082409a5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public.menu-toggles','data' => ['currentTab' => $menuTab]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public.menu-toggles'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['current-tab' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($menuTab)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0c5686dc4950cf36bdc07f33082409a5)): ?>
<?php $attributes = $__attributesOriginal0c5686dc4950cf36bdc07f33082409a5; ?>
<?php unset($__attributesOriginal0c5686dc4950cf36bdc07f33082409a5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0c5686dc4950cf36bdc07f33082409a5)): ?>
<?php $component = $__componentOriginal0c5686dc4950cf36bdc07f33082409a5; ?>
<?php unset($__componentOriginal0c5686dc4950cf36bdc07f33082409a5); ?>
<?php endif; ?>
                                </div>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category): ?>
                                    <div class="active-tab">
                                        <span class="tab-icon">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->icon_url): ?>
                                                <img src="<?php echo e($category->icon_url); ?>" alt="<?php echo e($category->localized_name); ?>" loading="lazy" />
                                            <?php else: ?>
                                                <?php echo e(mb_substr(mb_strtoupper($category->localized_name), 0, 1)); ?>

                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <span class="tab-label"><?php echo e(mb_strtoupper($category->localized_name)); ?></span>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->isMyob()): ?>
                                        <p class="font-serif italic text-[0.7rem] tracking-wide text-[var(--muted)] mt-2"><?php echo e(__('menu.myob_full_name')); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <div class="h-[1px] bg-[var(--divider)] mt-4 w-full"></div>
                            </div>

                            <div class="page-progress px-6 lg:px-10 relative z-10" aria-label="Page progress">
                                <div class="flex items-center justify-between gap-3 text-[0.55rem] tracking-[0.18em] uppercase text-[var(--muted)]">
                                    <span><?php echo e(__('menu.page_of', ['page' => $p, 'total' => $total])); ?></span>
                                    <span class="page-progress-dots" aria-hidden="true">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= $total; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <i class="<?php echo e($i === $p ? 'is-active' : ''); ?>"></i>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </span>
                                </div>
                                <div class="page-progress-track" aria-hidden="true"><span style="width: <?php echo e(($p / $total) * 100); ?>%"></span></div>
                            </div>

                            
                            <div class="page-scroller flex-1 overflow-y-auto no-scrollbar px-6 lg:px-10 pt-2 lg:pt-8 pb-10 relative z-10">
                                <div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category): ?>
                                        <?php $categoryAddons = $category->displayAddons(); ?>
                                        <?php echo $__env->make('livewire.public.menu.partials.addons', ['addons' => $categoryAddons, 'surface' => $surface], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->isMyob()): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $category->menuItemsBySubCategory(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <?php $groupLabels = \App\Models\MenuItem::sharedPriceLabels($group['items']); ?>
                                                <section class="<?php echo e($loop->first ? '' : 'mt-7 lg:mt-9'); ?>">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($group['label'] || $groupLabels): ?>
                                                        <div class="flex items-center gap-3 mb-3 lg:mb-4">
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($group['label']): ?>
                                                                <h3 class="gold-glow font-serif text-[0.7rem] lg:text-xs font-bold tracking-[0.25em] uppercase whitespace-nowrap"><?php echo e($group['label']); ?></h3>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <div class="h-[1px] flex-1 bg-[var(--divider)]"></div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($groupLabels): ?>
                                                                <?php echo $__env->make('livewire.public.menu.partials.price-labels', ['labels' => $groupLabels], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <div class="grid grid-cols-1 <?php echo e($groupLabels ? '' : 'md:grid-cols-2 lg:grid-cols-1'); ?> gap-x-8 gap-y-5 lg:gap-y-6">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                            <?php echo $__env->make('livewire.public.menu.partials.item', ['item' => $item, 'priceColumns' => (bool) $groupLabels, 'addons' => $categoryAddons, 'surface' => $surface], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </div>
                                                </section>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                <div class="text-center py-10 text-[var(--muted)] text-sm italic"><?php echo e(__('menu.empty_category')); ?></div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php else: ?>
                                            <?php $categoryLabels = \App\Models\MenuItem::sharedPriceLabels($category->menuItems); ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categoryLabels): ?>
                                                <div class="flex items-center gap-3 mb-3 lg:mb-4">
                                                    <div class="h-[1px] flex-1 bg-[var(--divider)]"></div>
                                                    <?php echo $__env->make('livewire.public.menu.partials.price-labels', ['labels' => $categoryLabels], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <div class="grid grid-cols-1 <?php echo e($categoryLabels ? '' : 'md:grid-cols-2 lg:grid-cols-1'); ?> gap-x-8 gap-y-5 lg:gap-y-6">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $category->menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <?php echo $__env->make('livewire.public.menu.partials.item', ['item' => $item, 'priceColumns' => (bool) $categoryLabels, 'addons' => $categoryAddons, 'surface' => $surface], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <div class="text-center py-10 text-[var(--muted)] text-sm italic"><?php echo e(__('menu.empty_category')); ?></div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php else: ?>
                                        <div class="text-center py-10 text-[var(--muted)] text-sm italic"><?php echo e(__('menu.empty_category')); ?></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    
                    <div class="side-tabs no-scrollbar">
                         <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tabCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button type="button" @click="goToPage(<?php echo e($loop->iteration); ?>)"
                                     <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tab-'.e($menuTab).'-'.e($category->id).''; ?>wire:key="tab-<?php echo e($menuTab); ?>-<?php echo e($category->id); ?>"
                                    style="--i: <?php echo e($loop->index); ?>"
                                    class="tab <?php echo e($loop->iteration === $page ? 'tab-active' : ''); ?>"
                                    :class="{ 'tab-active': page === <?php echo e($loop->iteration); ?> }"
                                    title="<?php echo e($category->localized_name); ?>">
                                <span class="tab-icon">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->icon_url): ?>
                                        <img src="<?php echo e($category->icon_url); ?>" alt="<?php echo e($category->localized_name); ?>" />
                                    <?php else: ?>
                                        <?php echo e(mb_substr(mb_strtoupper($category->localized_name), 0, 1)); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                                <span class="tab-text"><?php echo e($category->localized_name); ?></span>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    
    <div x-show="modalOpen"
         style="display: none;"
         class="absolute inset-0 z-40 flex items-end lg:items-center justify-center">

        <div x-show="modalOpen"
             x-transition.opacity
             @click="closeModal()"
             class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div x-show="modalOpen"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full lg:translate-y-8 lg:opacity-0"
             x-transition:enter-end="translate-y-0 lg:opacity-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0 lg:opacity-100"
             x-transition:leave-end="translate-y-full lg:translate-y-8 lg:opacity-0"
             :class="activeItem.surface === 'gold' ? 'surface-gold' : 'surface-dark'"
             class="w-full max-h-[85%] lg:max-h-[85vh] md:max-w-xl lg:max-w-4xl flex flex-col relative mx-1 mb-[-5px] lg:mb-0 p-6 pb-10 lg:p-8 rounded-t-[30px] lg:rounded-[24px] shadow-[0_-10px_40px_rgba(0,0,0,0.5)] z-10 overflow-hidden">

            <div class="flex justify-between items-center mb-5">
                <button x-show="activeItem.hasAR"
                        @click="is3DMode = !is3DMode"
                        :class="is3DMode ? 'bg-[var(--gold)] text-[var(--toggle-active-ink)] border-transparent' : 'bg-transparent text-[var(--ink)] border-[var(--line)]'"
                        class="text-[0.6rem] lg:text-xs font-bold px-4 py-2 border rounded-full flex items-center gap-2 hover:bg-[var(--divider)] transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    <span x-text="is3DMode ? <?php echo \Illuminate\Support\Js::from(__('menu.close_3d'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('menu.view_3d_ar'))->toHtml() ?>"></span>
                </button>
                <div x-show="!activeItem.hasAR" class="text-[0.6rem] lg:text-xs text-[var(--muted)] italic"><?php echo e(__('menu.no_3d')); ?></div>

                <button class="w-7 h-7 flex items-center justify-center rounded-full border border-[var(--line)] text-[var(--muted)] hover:text-[var(--ink)] transition-colors" @click="closeModal()">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 min-h-0 flex flex-col lg:flex-row gap-5 lg:gap-8 overflow-y-auto no-scrollbar">
                
                <template x-if="modalOpen && view !== 'ar' && is3DMode && activeItem.glb">
                    <div class="modal-3d lg:w-1/2 shrink-0"
                         @pointerdown.capture="modelDown($event)"
                         @pointerup.capture="modelUp($event)">
                        <model-viewer
                            id="modal-model-viewer"
                            :src="activeItem.glb"
                            :ios-src="activeItem.usdz || null"
                            :alt="activeItem.name"
                            ar
                            ar-modes="webxr scene-viewer quick-look"
                            ar-scale="auto"
                            ar-placement="floor"
                            camera-controls
                            auto-rotate
                            environment-image="neutral"
                            shadow-intensity="1"
                            loading="eager"
                            x-init="ensureModelViewer()"
                            x-on:progress="loadPct = Math.round($event.detail.totalProgress * 100)"
                            x-on:load="loadPct = 100"
                            x-on:error="loadErr = true"
                            x-on:ar-status="onArStatus($event)"
                            style="width:100%; height:100%; background:transparent; --poster-color: transparent;">
                            <button slot="ar-button" style="display:none"></button>
                            <div slot="progress-bar"></div>
                        </model-viewer>
                        <div class="model-loader" x-show="loadPct < 100 || loadErr">
                            <span x-text="loadErr ? <?php echo \Illuminate\Support\Js::from(__('menu.model_failed'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('menu.loading_model'))->toHtml() ?> + ' ' + loadPct + '%'"></span>
                            <div class="model-loader-bar" x-show="!loadErr"><div :style="'width:' + loadPct + '%'"></div></div>
                        </div>
                        <div class="modal-3d-hint"><?php echo e(__('menu.tap_for_ar')); ?></div>
                    </div>
                </template>

                <div class="flex-1">
                    <div class="flex justify-between items-baseline mb-4">
                        <h2 class="gold-glow font-serif text-[1.3rem] lg:text-2xl font-bold leading-tight pr-4" x-text="activeItem.name"></h2>
                        <span class="gold-glow text-[1.2rem] lg:text-xl font-bold whitespace-nowrap" x-show="!activeItem.prices || activeItem.prices.length < 2" x-text="activeItem.price"></span>
                    </div>

                    
                    <div class="flex flex-wrap gap-2 -mt-1 mb-4" x-show="activeItem.prices && activeItem.prices.length > 1">
                        <template x-for="(p, i) in (activeItem.prices || [])" :key="i">
                            <div class="flex flex-col items-center min-w-[4.5rem] px-3 py-1.5 rounded-xl border border-[var(--line)] bg-[var(--card)]">
                                <span class="text-[0.55rem] lg:text-[0.65rem] font-semibold uppercase tracking-[0.15em] text-[var(--muted)]" x-text="p.label || '—'"></span>
                                <span class="gold-glow text-[1rem] lg:text-lg font-bold" x-text="p.formatted"></span>
                            </div>
                        </template>
                    </div>

                    
                    <div class="flex flex-wrap items-center gap-1.5 -mt-1 mb-4" x-show="activeItem.addons && activeItem.addons.length > 0">
                        <span class="text-[0.6rem] lg:text-xs font-semibold uppercase tracking-[0.15em] text-[var(--muted)] mr-1"><?php echo e(__('menu.addons')); ?></span>
                        <template x-for="(a, i) in (activeItem.addons || [])" :key="i">
                            <span class="text-[0.65rem] lg:text-xs px-2.5 py-1 rounded-full border border-[var(--line)] text-[var(--ink)]">
                                <span x-text="a.label"></span>
                                <b class="text-[var(--gold)]" x-text="a.formatted"></b>
                            </span>
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 -mt-2 mb-4" x-show="!activeItem.available || activeItem.recommended || (activeItem.badges && activeItem.badges.length)">
                        <span class="stock-badge is-soldout" x-show="!activeItem.available"><?php echo e(__('menu.sold_out')); ?></span>
                        <span class="reco-badge" x-show="activeItem.recommended" x-text="'★ ' + activeItem.recommended"></span>
                        <template x-for="b in (activeItem.badges || [])" :key="b.code">
                            <span class="diet-badge" :style="'color:' + b.color" x-text="b.code + ' · ' + b.name"></span>
                        </template>
                    </div>

                    <p class="text-[0.7rem] lg:text-sm text-[var(--muted)] leading-relaxed mb-6" x-text="activeItem.desc || <?php echo \Illuminate\Support\Js::from(__('menu.no_description'))->toHtml() ?>"></p>

                    
                    <div class="grid gap-2 mb-4"
                         x-show="activeItem.nutrition && activeItem.nutrition.length > 0"
                         :style="'grid-template-columns: repeat(' + Math.min((activeItem.nutrition || []).length, 3) + ', minmax(0, 1fr))'">
                        <template x-for="n in (activeItem.nutrition || [])" :key="n.key">
                            <div class="bg-[var(--card)] rounded-xl py-3 px-1 text-center shadow-[0_2px_10px_rgba(0,0,0,0.03)] border border-[var(--line)]">
                                <div class="text-[0.55rem] text-[var(--muted)] font-medium mb-1 uppercase" x-text="n.label"></div>
                                <div class="text-[0.75rem] font-bold text-[var(--ink)]"><span x-text="n.value"></span> <span class="text-[0.6rem] font-medium text-[var(--muted)]" x-text="n.unit"></span></div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div x-show="view === 'ar'"
         style="display: none;"
         x-transition.opacity
         class="absolute inset-0 z-50 bg-black h-full w-full">

        <div class="absolute top-6 lg:top-10 left-0 w-full px-6 flex justify-between items-center z-20">
            <button class="w-9 h-9 rounded-full bg-[#222] border border-[#333] flex items-center justify-center text-white" @click="closeFullscreen3D()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="bg-[#5c4b3f] text-[#fbfaf6] text-[0.65rem] font-bold px-6 py-2 rounded-full tracking-widest opacity-90" x-text="activeItem.name">AR MODE</div>
            <div class="w-9 h-9"></div>
        </div>

        <div class="h-full w-full">
            <template x-if="view === 'ar' && activeItem.glb">
                <div class="relative w-full h-full">
                <model-viewer
                    :src="activeItem.glb"
                    :ios-src="activeItem.usdz || null"
                    x-init="ensureModelViewer()"
                    x-on:progress="loadPct = Math.round($event.detail.totalProgress * 100)"
                    x-on:load="loadPct = 100"
                    x-on:error="loadErr = true"
                    x-on:ar-status="onArStatus($event)"
                    alt=""
                    ar
                    ar-modes="webxr scene-viewer quick-look"
                    ar-scale="auto"
                    ar-placement="floor"
                    camera-controls
                    auto-rotate
                    environment-image="neutral"
                    shadow-intensity="1"
                    loading="eager"
                    style="width:100%; height:100%; background:transparent;">
                    <button slot="ar-button" style="position:absolute; bottom:32px; left:50%; transform:translateX(-50%); display:flex; align-items:center; gap:8px; padding:14px 24px; border:none; border-radius:9999px; background:#D4AF37; color:#1A1512; font-family:'Inter',sans-serif; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 8px 24px rgba(0,0,0,.4);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                        <?php echo e(__('menu.view_in_space')); ?>

                    </button>
                    <div slot="progress-bar"></div>
                </model-viewer>
                <div class="model-loader" x-show="loadPct < 100 || loadErr">
                    <span x-text="loadErr ? <?php echo \Illuminate\Support\Js::from(__('menu.model_failed'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('menu.loading_model'))->toHtml() ?> + ' ' + loadPct + '%'"></span>
                    <div class="model-loader-bar" x-show="!loadErr"><div :style="'width:' + loadPct + '%'"></div></div>
                </div>
                </div>
            </template>
            <p class="absolute bottom-6 left-0 right-0 text-center text-[0.65rem] text-[var(--muted)]"><?php echo e(__('menu.ar_unsupported_fallback')); ?></p>
        </div>
    </div>

    
    <div x-show="arAlert.open"
         style="display: none;"
         x-transition.opacity
         class="absolute inset-0 z-[60] flex items-center justify-center px-6"
         role="alertdialog"
         aria-modal="true"
         aria-labelledby="ar-alert-title"
         aria-describedby="ar-alert-desc">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeArAlert()"></div>

        <div x-show="arAlert.open"
             x-transition:enter="transition ease-out duration-200 transform"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             class="relative w-full max-w-xs surface-dark border border-[var(--line)] rounded-[20px] px-6 py-7 text-center shadow-[0_10px_40px_rgba(0,0,0,0.4)]">
            <div class="w-12 h-12 mx-auto mb-4 rounded-full border border-[var(--gold)] text-[var(--gold)] flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <h3 id="ar-alert-title" class="font-serif text-lg font-bold text-[var(--ink)] mb-2" x-text="arAlert.title"></h3>
            <p id="ar-alert-desc" class="text-[0.75rem] text-[var(--muted)] leading-relaxed mb-6" x-text="arAlert.message"></p>

            <button type="button"
                    x-ref="arAlertOk"
                    x-effect="if (arAlert.open) $nextTick(() => $refs.arAlertOk.focus())"
                    @click="closeArAlert()"
                    class="w-full py-3 rounded-full bg-[var(--gold)] text-[var(--accent-ink)] text-sm font-bold hover:opacity-90 transition-opacity">
                <?php echo e(__('menu.ok')); ?>

            </button>
            <button type="button"
                    x-show="view !== 'ar' && activeItem.glb"
                    @click="openFullscreen3D()"
                    class="w-full mt-2 py-2.5 rounded-full border border-[var(--line)] text-[var(--ink)] text-xs font-semibold hover:bg-[var(--divider)] transition-colors">
                <?php echo e(__('menu.view_3d_fullscreen')); ?>

            </button>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/livewire/public/menu/index.blade.php ENDPATH**/ ?>