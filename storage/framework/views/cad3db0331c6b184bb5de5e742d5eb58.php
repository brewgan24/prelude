<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['item']));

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

foreach (array_filter((['item']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if (! $__env->hasRenderedOnce('ceb33ec1-7cab-4026-8f10-c7c3ffb16bc9')): $__env->markAsRenderedOnce('ceb33ec1-7cab-4026-8f10-c7c3ffb16bc9'); ?>
<style>
    .prelude-viewer-area {
        width: 100%;
        height: 320px;
        background: radial-gradient(ellipse at center, #f0e8d8 0%, #dfd3b8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .prelude-viewer-area model-viewer {
        width: 100%;
        height: 100%;
        --poster-color: transparent;
    }
    .prelude-model-hint {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0,0,0,.5);
        color: #fff;
        font-size: 10px;
        padding: 5px 12px;
        border-radius: 20px;
        letter-spacing: 1px;
        white-space: nowrap;
        pointer-events: none;
    }
    .prelude-viewer-placeholder {
        font-family: 'Playfair Display', serif;
        font-size: 60px;
        color: #7D4F2E;
        opacity: .25;
    }
</style>
<?php endif; ?>

<?php
    $toRelativeAssetPath = function (?string $url) {
        if (!$url) {
            return null;
        }

        // Kalau URL-nya absolut seperti http://prelude.test/storage/models/file.glb,
        // ambil hanya path-nya: /storage/models/file.glb
        $path = parse_url($url, PHP_URL_PATH) ?: $url;

        // Pastikan selalu diawali /
        return '/' . ltrim($path, '/');
    };

    $glbSrc = $toRelativeAssetPath($item->glb_asset);
    $usdzSrc = $toRelativeAssetPath($item->usdz_asset);
?>

<div class="prelude-viewer-area" wire:ignore>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->has_3d_assets): ?>
        <model-viewer
            data-detail-model-viewer
            src="<?php echo e($glbSrc); ?>"
            <?php if($usdzSrc): ?>
                ios-src="<?php echo e($usdzSrc); ?>"
            <?php endif; ?>
            alt="<?php echo e($item->localized_name); ?>"
            auto-rotate
            camera-controls
            shadow-intensity="1"
            exposure="1"
            environment-image="neutral"
            ar
            ar-modes="webxr scene-viewer quick-look"
            ar-scale="auto"
            ar-placement="floor"
            style="width:100%; height:100%;"
            loading="eager"
            reveal="auto"
        >
            <div slot="progress-bar" style="display:none"></div>
            <button slot="ar-button" style="display:none"></button>
        </model-viewer>
        
        <div class="prelude-model-hint">
            <?php echo e(__('menu.drag_hint')); ?>

        </div>
    <?php else: ?>
        <div class="prelude-viewer-placeholder">
            <?php echo e(mb_substr($item->localized_name, 0, 1)); ?>

        </div>
        <div class="prelude-model-hint"><?php echo e(__('menu.model_unavailable')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\ThinkPad\Herd\prelude\resources\views/components/public/model-viewer.blade.php ENDPATH**/ ?>