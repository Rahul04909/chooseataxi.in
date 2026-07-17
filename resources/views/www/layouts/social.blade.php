<div class="jbs-blox-footer d-flex align-items-center justify-content-between">
    <div class="blox-first-footer">
        <div class="ftr-share-block">
            <ul class="p-0 d-flex align-items-center">
                <li class="me-2"><strong class="fw-medium text-dark">Follow us:</strong>
                    @empty(!config('social.facebook.url'))
                    <li class="me-1"><a href="{{ config('social.facebook.url') }}"
                            title={{ config('social.facebook.label') }} target="_blank" rel="nofollow"
                            class="square--40 rounded-3 gray-simple fs-6"><i
                                class="{{ config('social.facebook.icon') }}"></i></a></li>
                @endempty
                @empty(!config('social.instagram.url'))
                    <li class="me-1"><a href="{{ config('social.instagram.url') }}"
                            title={{ config('social.instagram.label') }} target="_blank" rel="nofollow"
                            class="square--40 rounded-3 gray-simple fs-6"><i
                                class="{{ config('social.instagram.icon') }}"></i></a></li>
                @endempty
                @empty(!config('social.twitter.url'))
                    <li class="me-1"><a href="{{ config('social.twitter.url') }}"
                            title={{ config('social.twitter.label') }} target="_blank" rel="nofollow"
                            class="square--40 rounded-3 gray-simple fs-6"><i
                                class="{{ config('social.twitter.icon') }}"></i></a></li>
                @endempty
                @empty(!config('social.linkedin.url'))
                    <li class="me-1"><a href="{{ config('social.linkedin.url') }}"
                            title={{ config('social.linkedin.label') }} target="_blank" rel="nofollow"
                            class="square--40 rounded-3 gray-simple fs-6"><i
                                class="{{ config('social.linkedin.icon') }}"></i></a></li>
                @endempty
                @empty(!config('social.google-plus.url'))
                    <li class="me-1"><a href="{{ config('social.google-plus.url') }}"
                            title={{ config('social.google-plus.label') }} target="_blank" rel="nofollow"
                            class="square--40 rounded-3 gray-simple fs-6"><i
                                class="{{ config('social.google-plus.icon') }}"></i></a></li>
                @endempty
                @empty(!config('social.youtube.url'))
                    <li class="me-1"><a href="{{ config('social.youtube.url') }}"
                            title={{ config('social.youtube.label') }} target="_blank" rel="nofollow"
                            class="square--40 rounded-3 gray-simple fs-6"><i
                                class="{{ config('social.youtube.icon') }}"></i></a></li>
                @endempty
            </ul>
        </div>
    </div>
</div>
