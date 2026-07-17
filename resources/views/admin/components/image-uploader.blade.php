@isset($imagesInputName)
    $('#{{ $imagesInputName }}').imageUploader({
    preloaded: @json($preloaded ?? []),
    preloadedInputName: '{{ $imagesInputName }}_old',
    imagesInputName: '{{ $imagesInputName }}',
    label: 'Drag & Drop Media',
    extensions: ['.jpg', '.jpeg', '.png', '.JPG', '.JPEG', '.PNG', '.gif', '.svg', '.webp'],
    mimes: ['image/jpeg', 'image/webp', 'image/png', 'image/gif', 'image/svg+xml'],
    maxSize: undefined,
    maxFiles: 15,
    });
@endisset
