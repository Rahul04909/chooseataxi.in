<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
    <div class="verticle-blog-wrap bg-white p-2 rounded-2 border h-100">
        <article>
            <a href="{{ route('www.blogs.show', $blog->slug) }}"><img
                    {{ !@$lazy ? '' : 'data-' }}src="{{ $blog->getImage('image', 'x400') }}"
                    class="img-fluid rounded-2 {{ !@$lazy ? '' : 'lazy blog-img-placeholder' }}"
                    alt="{{ $blog->getImageAlt('image', 2) ?? $blog->name }}"></a>
        </article>
        <div class="article-caption py-2">
            <div class="d-inline-flex label text-success bg-light-success">
                <span>{{ implode(', ', $blog->collections->pluck('name')->toArray()) }}</span>
            </div>
            <div class="article-heads my-3">
                <h4 class="font--bold mb-1">{{ $blog->name }}</h4>
            </div>
            <div class="article-desc mb-3">
                <p class="m-0">{{ $blog->tag_line }}</p>
            </div>
            <div class="article-links">
                <a href="{{ route('www.blogs.show', $blog->slug) }}" class="text-seegreen font--bold ">Continue
                    Reading <i class="fas fa-arrow-circle-right ms-1"></i></a>
            </div>
        </div>
    </div>

</div>
