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

    <x-public.app-shell class="is-detail surface-{{ $surface }}">

        {{-- Back navigation --}}
        <div class="prelude-detail-back">
            <a
                href="{{ route('public.menu.index') }}"
                class="prelude-back-btn"
                wire:navigate
                aria-label="{{ __('menu.back_to_menu') }}"
            >←</a>
            <div class="prelude-detail-back-title">{{ __('menu.menu_detail') }}</div>
        </div>

        {{-- 3D Viewer --}}
        <div class="model-viewer-wrapper" wire:ignore>
            <x-public.model-viewer :item="$menuItem" />
        </div>

        {{-- Product info --}}
        <div class="prelude-prod-info">
            @if($menuItem->category)
                <div class="prelude-prod-category">{{ $menuItem->category->localized_name }}</div>
            @endif

            <h1 class="prelude-prod-name">
                @if($menuItem->is_recommended === 'member_choice')
                    <span class="gold-glow" style="font-size: 24px;" title="{{ __('menu.member_choice') }}">★</span>
                @elseif($menuItem->is_recommended === 'chef_recommendation')
                    <span class="gold-glow" style="font-size: 24px;" title="{{ __('menu.chef_pick') }}">✦</span>
                @endif
                <span class="gold-glow">{{ $menuItem->localized_name }}</span>
            </h1>

            @php $detailPrices = $menuItem->displayPrices(); @endphp
            @if(count($detailPrices) > 1)
                <div class="prelude-prod-prices">
                    @foreach($detailPrices as $price)
                        <div>
                            <span class="prelude-prod-price-label">{{ $price['label'] ?? '—' }}</span>
                            <span class="prelude-prod-price gold-glow">{{ $price['formatted'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="prelude-prod-price"><span class="gold-glow">{{ $menuItem->formatted_price }}</span></div>
            @endif

            @php $detailAddons = $menuItem->category?->displayAddons() ?? []; @endphp
            @if(! empty($detailAddons))
                <div class="prelude-prod-addons">
                    <span class="prelude-prod-price-label">{{ __('menu.addons') }}</span>
                    @foreach($detailAddons as $addon)
                        <span class="prelude-addon-chip">{{ $addon['label'] }} <b>{{ $addon['formatted'] }}</b></span>
                    @endforeach
                </div>
            @endif

            @if($menuItem->dietaryBadges->isNotEmpty())
                <div class="prelude-prod-badges">
                    @foreach($menuItem->dietaryBadges as $badge)
                        <span
                            class="prelude-badge"
                            style="background: var(--toggle-bg); color: var(--ink); border: 1px solid var(--line);"
                        >{{ $badge->code }} {{ $badge->name }}</span>
                    @endforeach
                </div>
            @endif

            @if($menuItem->localized_description)
                <div class="prelude-prod-desc">{{ $menuItem->localized_description }}</div>
            @endif
        </div>

        {{-- Nutrition Grid --}}
        @php $nutrients = $menuItem->displayNutrients(); @endphp

        @if(count($nutrients))
            <div class="prelude-nutrition-grid">
                @foreach($nutrients as $nutrient)
                    <div class="prelude-nutr-card">
                        <div class="prelude-nutr-val">
                            {{ $nutrient['value'] }}<span class="prelude-nutr-unit">{{ $nutrient['unit'] }}</span>
                        </div>
                        <div class="prelude-nutr-lbl">{{ $nutrient['label'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- AR Button — disabled until model loads --}}
        @if($menuItem->has_3d_assets)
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
                    {{ __('menu.loading') }}
                </button>
            </div>

            {{-- Progress bar below AR button --}}
            <div id="arProgressContainer" class="prelude-ar-progress-container">
                <div class="prelude-ar-progress-track">
                    <div id="arProgressBar" class="prelude-ar-progress-fill"></div>
                </div>
                <span id="arProgressText" class="prelude-ar-progress-text">{{ __('menu.loading_3d') }}</span>
            </div>
        @endif

        {{-- Footer --}}
        <div class="prelude-price-footer">
            {{ __('menu.price_note') }}<br>
            {{ __('menu.dietary_note') }}
        </div>

        {{-- AR Not Supported Popup --}}
        <div id="arCustomPopup" class="ar-popup-overlay">
            <div class="ar-popup-box">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 16px;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div class="ar-popup-title">{{ __('menu.ar_not_supported') }}</div>
                <div class="ar-popup-desc">
                    {{ __('menu.ar_not_supported_desc') }}
                </div>
                <button type="button" class="ar-popup-close-btn" onclick="closeArPopup()">{{ __('menu.ok') }}</button>
            </div>
        </div>

    </x-public.app-shell>

    {{-- AR Script --}}
    <script>
        var arI18n = @js([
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
        ]);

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
