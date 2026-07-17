<div class="service-block">
    <div class="service-block_img">
        <a href="{{ route('www.collections.show', $collection->slug) }}"><img
                {{ !@$lazy ? '' : 'data-' }}src="{{ $collection->getImage('image', 'x400') }}"
                class="img-fluid rounded-2 {{ !@$lazy ? '' : 'lazy collection-img-placeholder' }}"
                alt="{{ $collection->getImageAlt('image', 2) ?? $collection->name }}"></a>
    </div>
    <div class="service-block_content">
        <h3 class="service-block_title">
            <a href="{{ route('www.collections.show', $collection->slug) }}">{{ $collection->name }}</a>
        </h3>
        @empty(!$collection->tag_line)
            <p class="service-block_text">
                {{ $collection->tag_line }}
            </p>
        @endempty
        <a href="{{ route('www.collections.show', $collection->slug) }}" class="layer-btn" tabindex="0">Read More</a>
    </div>
</div>
