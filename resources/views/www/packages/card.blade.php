<div class="blog-card">
    <div class="blog-img">
        <a href="{{ route('www.packages.show', $package->slug) }}"><img
                {{ !@$lazy ? '' : 'data-' }}src="{{ $package->getImage('image', 'x400')?$package->getImage('image', 'x400'):asset('www/images/1704467638-x400.webp') }}"
                class="img-fluid rounded-2 {{ !@$lazy ? '' : 'lazy package-img-placeholder' }}"
                alt="{{ $package->getImageAlt('image', 2) ?? $package->name }}"></a>
    </div>
    <div class="blog-content">
        <h6 class="blog-title">
            <a href="{{ route('www.packages.show', $package->slug) }}">{{ $package->name }}</a>
        </h6>
        <p class="text-white"></p>
        <p>
            {{ $package->tag_line }}
        </p>
        <a href="{{ route('www.packages.show', $package->slug) }}" class="link-btn">Read More <i
                class="fas fa-arrow-right"></i></a>
    </div>
</div>
