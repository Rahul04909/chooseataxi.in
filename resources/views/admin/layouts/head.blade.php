<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">

@isset($title)
    <title>{{ $title }}</title>
@endisset
@isset($keywords)
    <meta name="keywords" content="{{ $keywords }}">
@endisset
@isset($description)
    <meta name="description" content="{{ $description }}">
@endisset
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Favicons -->
<link href="{{ config('company.app.favicon') }}" rel="icon">

<!-- Google Fonts -->
<link href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<!-- Vendor CSS Files -->
<link href="{{ asset('admin') }}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" />
<link href="{{ asset('admin') }}/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/base/jquery-ui.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.1.0/sweetalert2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link href="{{ asset('admin') }}/vendor/quill/quill.snow.css" rel="stylesheet">
<link href="{{ asset('admin') }}/vendor/quill/quill.bubble.css" rel="stylesheet">
<link href="{{ asset('admin') }}/vendor/remixicon/remixicon.css" rel="stylesheet">
<link href="{{ asset('admin') }}/vendor/simple-datatables/style.css" rel="stylesheet">

<link href="{{ asset('admin') }}/css/style.css" rel="stylesheet">
