<footer id="footer" class="footer">
    <div class="copyright">
        &copy; Copyright <strong><span>{{ config('app.name') }}</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
        Designed by
        <a href="{{ config('app.url') }}">{{ config('app.name') }}</a>
    </div>
</footer>
<!-- End Footer -->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>


<div class="modal fade" data-bs-backdrop="static" id="internet-check" tabindex="-1"
    aria-labelledby="internet-check-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content ">
            <div class="modal-header">
                <h5 class="modal-title in-title"><i class="bi bi-wifi"></i> You're online now</h5>
            </div>
            <div class="modal-body">
                <p class="in-text fs-3">Hurray! Internet is connected.</p>
            </div>
        </div>
    </div>
</div>
