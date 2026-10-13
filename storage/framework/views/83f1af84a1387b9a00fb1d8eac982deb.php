<?php if (isset($component)) { $__componentOriginalb525200bfa976483b4eaa0b7685c6e24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-widgets::components.widget','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-widgets::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <!-- Container Utama -->
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            
            <!-- Judul -->
            <h3 style="font-size: 0.875rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #9ca3af; margin: 0;">
                <?php echo e(__('admin.widgets.availability')); ?>

            </h3>
            
            <!-- Angka Ketersediaan -->
            <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <span style="font-size: 2.25rem; font-weight: 700; color: #16a34a; line-height: 1; display: block;">
                        <?php echo e($available ?? 16); ?>

                    </span>
                    <span style="font-size: 0.875rem; font-weight: 500; color: #9ca3af; display: block; margin-top: 0.25rem;">
                        <?php echo e(__('admin.widgets.available')); ?>

                    </span>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 1.5rem; font-weight: 700; color: #dc2626; line-height: 1; display: block;">
                        <?php echo e($soldOut ?? 2); ?>

                    </span>
                    <span style="font-size: 0.875rem; font-weight: 500; color: #9ca3af; display: block; margin-top: 0.25rem;">
                        <?php echo e(__('admin.widgets.sold_out')); ?>

                    </span>
                </div>
            </div>

            <!-- Progress Bar Background -->
            <div style="width: 100%; background-color: #374151; border-radius: 9999px; height: 0.75rem; margin-top: 0.25rem; overflow: hidden;">
                <!-- Progress Bar Hijau (Dinamis) -->
                <div style="height: 100%; background-color: #16a34a; border-radius: 9999px; width: <?php echo e($percentage ?? 89); ?>%; transition: width 1s ease-out;"></div>
            </div>
            
            <!-- Keterangan Persentase -->
            <p style="font-size: 0.75rem; font-weight: 500; color: #9ca3af; margin: 0;">
                <?php echo e(__('admin.widgets.availability_percentage', ['percentage' => $percentage ?? 0])); ?>

            </p>

        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $attributes = $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $component = $__componentOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?><?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/filament/widgets/menu-availability-widget.blade.php ENDPATH**/ ?>