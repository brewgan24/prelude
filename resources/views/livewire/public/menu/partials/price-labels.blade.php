{{-- Variant labels (e.g. SINGLE / TRIPLE) aligned above the item price columns. --}}
<span class="price-cols price-labels shrink-0">
    @foreach($labels as $label)
        <span>{{ $label }}</span>
    @endforeach
</span>
