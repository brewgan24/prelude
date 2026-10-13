@php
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
@endphp

<div class="cursor-pointer group menu-item {{ $item->is_available ? '' : 'is-soldout' }}"
     @click="openModal({
         id: {{ $item->id }},
         name: @js($item->localized_name),
         price: @js($priceDisplay),
         prices: @js($prices),
         addons: @js($addons ?? []),
         available: {{ $item->is_available ? 'true' : 'false' }},
         desc: @js($item->localized_description ?? ''),
         hasAR: {{ $hasAR ? 'true' : 'false' }},
         glb: @js($item->glb_asset),
         usdz: @js($item->usdz_asset),
         nutrition: @js($nutritionData),
         recommended: @js($recoLabel),
         badges: @js($badgesData),
         surface: @js($surface ?? 'dark')
     })">
     <div class="flex items-baseline w-full item-main">
        <span class="gold-glow text-[0.75rem] lg:text-sm font-bold group-hover:brightness-125 transition">
            {{ $item->localized_name }}
        </span>
        @if($item->is_available)
            <div class="dotted-leader group-hover:border-[var(--line)]"></div>
        @else
            <div class="dotted-leader leader-with-status group-hover:border-[var(--line)]">
                <span class="stock-badge is-soldout">{{ __('menu.sold_out') }}</span>
            </div>
        @endif
         @if($priceColumns)
            {{-- Labels are shown once in the group heading --}}
            <span class="item-price price-cols text-[0.8rem] lg:text-sm font-bold text-[var(--ink)]">
                @foreach($prices as $price)
                    <span class="gold-glow" title="{{ $price['label'] }}">{{ $price['formatted'] }}</span>
                @endforeach
            </span>
        @elseif(count($prices) > 1)
            {{-- Only this item has variants: small label above each price --}}
            <span class="item-price price-stack text-[0.8rem] lg:text-sm font-bold text-[var(--ink)]">
                @foreach($prices as $price)
                    <span class="price-stack-cell">
                        <span class="price-stack-label">{{ $price['label'] }}</span>
                        <span class="gold-glow">{{ $price['formatted'] }}</span>
                    </span>
                @endforeach
            </span>
        @else
            <span class="item-price gold-glow text-[0.8rem] lg:text-sm font-bold whitespace-nowrap">{{ $priceDisplay }}</span>
        @endif
    </div>
    @if($recoLabel || $badgesData->isNotEmpty())
        <div class="flex flex-wrap items-center gap-1 mt-1">
            @if($recoLabel)
                <span class="reco-badge">★ {{ $recoLabel }}</span>
            @endif
            @foreach($badgesData as $badge)
                <span class="diet-badge" style="color: {{ $badge['color'] }}" title="{{ $badge['name'] }}">{{ $badge['code'] }}</span>
            @endforeach
        </div>
    @endif
</div>
