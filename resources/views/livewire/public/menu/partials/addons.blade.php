{{-- Category-wide optional add-ons, e.g. "+ Large 5K". --}}
@if(! empty($addons))
    <div class="addon-line mb-4 lg:mb-5">
        @foreach($addons as $addon)
            <span>+ {{ $addon['label'] }} <b>{{ ltrim($addon['formatted'], '+') }}</b></span>
        @endforeach
    </div>
@endif
