<section class="py-3 bg-light">
    <div class="container">
        <div class="row px-4 px-lg-5 py-lg-4 align-items-center">
            <div class="col-lg-6">
                <h1 class="h2 text-uppercase mb-0">{{ $title }}</h1>
            </div>
            <div class="col-lg-6 text-lg-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-lg-end mb-0 px-0 bg-light">
                        <li class="breadcrumb-item"><a class="text-dark" href="{{ route('www.home') }}">Home</a></li>
                        @if (@$navProducts)
                            <li class="breadcrumb-item"><a class="text-dark"
                                    href="{{ route('www.products.index') }}">Products</a></li>
                        @endif
                        @if (@$navCollections)
                            <li class="breadcrumb-item"><a class="text-dark"
                                    href="{{ route('www.collections.index') }}">Collections</a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
