<div class="card overflow-hidden shadow"> <a href="{{ route('www.blogs.show', $blog->slug) }}"><img class="card-img-top"
            src="{{ $blog->getImage('image', 'x400') }}" alt="{{ $blog->getImageAlt('image', 2) ?? $blog->name }}" /></a>
    <div class="card-body py-4 px-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between mb-3">
            <div class="text-secondary fw-medium h4"><a class="link-900 text-decoration-none stretched-link"
                    href="{{ route('www.blogs.show', $blog->slug) }}">{{ $blog->name }}</a>
            </div><span class="fs-1 fw-medium">Read More</span>
        </div>
        <div class="d-flex align-items-center"> <img src="{{ asset('www') }}/assets/img/dest/navigation.svg"
                style="margin-right: 14px" width="20" alt="navigation" /><span
                class="fs-0 fw-medium">{{ $blog->tag_line }}</span>
        </div>
    </div>
</div>
