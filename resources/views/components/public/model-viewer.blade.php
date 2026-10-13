@props(['item'])

@once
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
@endonce

@php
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
@endphp

<div class="prelude-viewer-area" wire:ignore>
    @if($item->has_3d_assets)
        <model-viewer
            data-detail-model-viewer
            src="{{ $glbSrc }}"
            @if($usdzSrc)
                ios-src="{{ $usdzSrc }}"
            @endif
            alt="{{ $item->localized_name }}"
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
            {{ __('menu.drag_hint') }}
        </div>
    @else
        <div class="prelude-viewer-placeholder">
            {{ mb_substr($item->localized_name, 0, 1) }}
        </div>
        <div class="prelude-model-hint">{{ __('menu.model_unavailable') }}</div>
    @endif
</div>
