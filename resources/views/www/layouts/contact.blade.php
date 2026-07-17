@empty(!config('company.phone.primary.number'))
    <p>
        <b>Mr. Sumit Gupta</b>
    </p>
    <p>
        <i class="fa fa-phone-alt me-3"></i>
        <a href="tel:{{ config('company.phone.primary.number') }}">{{ config('company.phone.primary.label') }}</a>
    </p>
@endempty
@empty(!config('company.phone.secondary.number'))
    <p>
        <i class="fa fa-phone-alt me-3"></i>
        <a href="{{ config('company.phone.secondary.number') }}">{{ config('company.phone.secondary.label') }}</a>
    </p>
@endempty
@empty(!config('company.whatsapp.primary.number'))
    <p>
        <i class="fab fa-whatsapp me-3"></i>
        <a href="https://api.whatsapp.com/send?phone={{ config('company.whatsapp.primary.number') }}&amp;text={{ config('company.whatsapp.primary.message') }}"
            title={{ config('social.facebook.label') }} target="_blank">{{ config('company.whatsapp.primary.label') }}</a>
    </p>
@endempty
@empty(!config('company.whatsapp.secondary.number'))
    <p>
        <i class="fab fa-whatsapp me-3"></i>
        <a href="https://api.whatsapp.com/send?phone={{ config('company.whatsapp.secondary.number') }}&amp;text={{ config('company.whatsapp.secondary.message') }}"
            title={{ config('social.facebook.label') }}
            target="_blank">{{ config('company.whatsapp.secondary.label') }}</a>
    </p>
@endempty
@empty(!config('company.email.primary'))
    <p>
        <i class="fa fa-envelope me-3"></i> <a
            href="mailto:{{ config('company.email.primary') }}">{{ config('company.email.primary') }}</a>
    </p>
@endempty
@empty(!config('company.email.secondary'))
    <p>
        <i class="fa fa-envelope me-3"></i> <a
            href="mailto:{{ config('company.email.secondary') }}">{{ config('company.email.secondary') }}</a>
    </p>
@endempty
<p>
    <i class="fas fa-globe me-3"></i> <a href="#">www.starmaxpipes.com</a>
</p>
