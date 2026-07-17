<ul class="p-0 m-0 mt-4">
    @empty(!config('company.address.primary') && !config('company.address.secondary'))
        <li class="mb-3"><i class="fa fa-map-marker-alt text-primary fs-5 me-3"></i><span class="text-dark">
                Reach Us</span><br>
            @empty(!config('company.address.primary'))
                <span class="text-muted fw-semibold ms-4">{{ config('company.address.primary') }}</span>
            @endempty
            @empty(!config('company.address.secondary'))
                <span class="text-muted fw-semibold ms-4">{{ config('company.address.secondary') }}</span>
            @endempty
        </li>
    @endempty
    @empty(!config('company.phone.primary.number') && !config('company.phone.secondary.number'))
        <li class="mb-3"><i class="fa-sharp fa-solid fa-phone-volume text-primary fs-5 me-3"></i><span class="text-dark">
                Call Us</span><br>
            @empty(!config('company.phone.primary.number'))
                <a href="tel:{{ config('company.phone.primary.number') }}" class="ms-4"><span
                        class="text-muted fw-semibold">{{ config('company.phone.primary.label') }}</span></a>
            @endempty
            @empty(!config('company.phone.secondary.number'))
                , <a href="tel:{{ config('company.phone.secondary.number') }}" class="ms-4"><span
                        class="text-muted fw-semibold">{{ config('company.phone.secondary.label') }}</span></a>
            @endempty
        </li>
    @endempty
    @empty(!config('company.whatsapp.primary.number') && !config('company.whatsapp.secondary.number'))
        <li class="mb-3"><i class="fa-brands fa-whatsapp text-primary fs-5 me-3"></i><span class="text-dark">
                Whatsapp Us</span><br>
            @empty(!config('company.whatsapp.primary.number'))
                <a href="https://api.whatsapp.com/send?phone={{ config('company.whatsapp.primary.number') }}&amp;text={{ config('company.whatsapp.primary.message') }}"
                    class="ms-4"><span
                        class="text-muted fw-semibold">{{ config('company.whatsapp.primary.label') }}</span></a>
            @endempty
            @empty(!config('company.phone.secondary.number'))
                , <a href="https://api.whatsapp.com/send?phone={{ config('company.whatsapp.secondary.number') }}&amp;text={{ config('company.whatsapp.secondary.message') }}"
                    class="ms-4"><span
                        class="text-muted fw-semibold">{{ config('company.whatsapp.secondary.label') }}</span></a>
            @endempty
        </li>
    @endempty
    @empty(!config('company.email.primary') && !config('company.email.secondary'))
        <li class="mb-3"><i class="fa-regular fa-envelope text-primary fs-5 me-3"></i><span class="text-dark">
                Mail Us</span><br>
            @empty(!config('company.email.primary'))
                <a href="mail:{{ config('company.email.primary') }}" class="ms-4"><span
                        class="text-muted fw-semibold">{{ config('company.email.primary') }}</span></a>
            @endempty
            @empty(!config('company.email.secondary'))
                , <a href="mail:{{ config('company.email.secondary') }}" class="ms-4"><span
                        class="text-muted fw-semibold">{{ config('company.email.secondary') }}</span></a>
            @endempty
        </li>
    @endempty
</ul>
