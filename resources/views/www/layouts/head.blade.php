<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>{{ $title }}</title>
<meta name="keywords" content="{{ $keywords ?? config('app.name') }}">
<meta name="description" content="{{ $description ?? config('app.name') }}">
<meta property="og:locale" content="en_US" />
<meta property="og:title" content="{{ $title ?? config('app.name') }}" />
<meta property="og:description" content="{{ $description ?? config('app.name') }}" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:image" content="{{ $image ?? config('company.app.logo') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta property="og:type" content="company" />
<meta property="og:site_name" content="{{ config('app.name') }}" />
<meta name="twitter:card" content="summary" />
<meta name="twitter:url" content="{{ url()->current() }}" />
<meta name="twitter:title" content="{{ $title ?? config('app.name') }}" />
<meta name="twitter:description" content="{{ $description ?? config('app.name') }}" />
<meta name="twitter:image" content="{{ $image ?? config('company.app.logo') }}" />
<meta name="author" content="{{ config('app.name') }}">
<link rel="canonical"
    href="{{ url()->current() }}{{ request()->get('page') ? '?page=' . request()->get('page') : '' }}" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ config('company.app.favicon') }}" />
<link rel="icon" type="image/png" sizes="32x32" href="{{ config('company.app.favicon') }}" />
<link rel="icon" type="image/png" sizes="16x16" href="{{ config('company.app.favicon') }}" />
<link rel="shortcut icon" type="image/x-icon" href="{{ config('company.app.favicon') }}" />
{{-- <link rel="manifest" href="{{ asset('www') }}/assets/img/favicons/manifest.json" /> --}}
<meta name="msapplication-TileImage" content="{{ config('company.app.favicon') }}" />
<meta name="theme-color" content="#ffffff" />
@if (config('app.env') == 'production')
    <meta name="google-site-verification" content="K77BbzoeqHXCH0fxMDjNO6OBBJTUF9KxfRZ18FU8op4" />
    <meta name="robots" content="index,follow" />
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PCR9WNWW');
    </script>
    <!-- End Google Tag Manager -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "{{config('app.name')}}",
            "url": "{{config('app.url')}}",
            "logo": "{{config('company.app.favicon')}}",
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "08058602516",
                "contactType": "customer service",
                "areaServed": "IN",
                "availableLanguage": ["en","Hindi"]
            },
            "sameAs": [
                "https://www.facebook.com/people/Choose-A-Taxi/61559040129314/"
            ]
        }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org/",
        "@type": "Product",
        "name": "One Way trip | Round Trip | Rental Cab Booking Services",
        "image": "{{config('company.app.favicon')}}",
        "description": "Choose A Taxi stands out as a premier transportation service committed to providing an unparalleled travel experience. Boasting a diverse fleet of meticulously maintained vehicles, the service caters to various preferences, from sleek sedans to spacious SUVs. What truly sets Choose A Taxi apart is its team of professional chauffeurs. Beyond their driving expertise, these individuals are trained to prioritize customer service, ensuring a warm greeting and a helpful attitude throughout your journey.",
        "brand": "{{config('app.name')}}",
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "4.5",
            "bestRating": "5",
            "worstRating": "1",
            "ratingCount": "4567"
        }
    }
    </script>
@else
    <meta name="robots" content="noindex,nofollow" />
@endif

@if (config('app.amp'))
    <link rel="amphtml" href="{{ getRoute() }}">
@endif
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css'>
<link
    href="https://fonts.googleapis.com/css2?family=Radio+Canada:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap"
    rel="stylesheet" />

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />

<link rel="stylesheet" href="{{ asset('www') }}/css/app.min.css" />
<link rel="stylesheet" href="{{ asset('www') }}/css/fontawesome.min.css" />
<link rel="stylesheet" href="{{ asset('www') }}/css/jquery-ui.css" />
<link rel="stylesheet" href="{{ asset('www') }}/css/jquery.timepicker.min.css" />
<link rel="stylesheet" href="{{ asset('www') }}/css/style.css" />
<style>
    .taxi-moving-road {
        display: block !important;
    }

    .passenger-reviews {
        padding-top: 120px;
    }
</style>
