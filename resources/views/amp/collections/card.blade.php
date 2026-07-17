<a class="category-item {{ $mb ? 'mb-4' : '' }}" href="{{ route('www.collections.show', $collection->slug) }}">
    <img data-src="{{ $collection->getImage('image', 'x400') }}"
        alt="{{ $collection->getImageAlt('image', 2) ?? $collection->name }}"
        class="img-fluid lazy collection-img-placeholder" /><strong
        class="category-item-title">{{ $collection->name }}</strong>
</a>
