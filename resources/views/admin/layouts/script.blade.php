<!-- Vendor JS Files -->
<script src="{{ asset('admin') }}/vendor/apexcharts/apexcharts.min.js"></script>
<script src="{{ asset('admin') }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('admin') }}/vendor/chart.js/chart.umd.js"></script>
<script src="{{ asset('admin') }}/vendor/echarts/echarts.min.js"></script>
<script src="{{ asset('admin') }}/vendor/quill/quill.min.js"></script>
<script src="{{ asset('admin') }}/vendor/simple-datatables/simple-datatables.js"></script>
<script src="{{ asset('admin') }}/vendor/tinymce/tinymce.min.js"></script>
<script src="{{ asset('admin') }}/vendor/php-email-form/validate.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.1.0/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Template Main JS File -->
<script src="{{ asset('admin') }}/js/main.js"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var wrapper = ".main, aside";
    var ajaxMessage = ".ajax-message";
    var ajaxMessageModal = ".ajax-message-modal";

    $(wrapper).on('click', '.non-href', function() {
        window.location.href = $(this).data('url');
    });

    $('[name="phone"], .phone').on("keyup", function() {
        $(this).val($(this).val().replace(/^0*(.+)/, '$1'));
    });

    setInterval(function() {
        if (navigator.onLine) {
            $("#internet-check").modal('hide');
            $(".in-title").html(
                '<span class="text-success"><i class="bi bi-wifi"></i> You\'re online now</span>');
            $(".in-text").text("Hurray! Internet is connected.");
        } else {
            $("#internet-check").modal('show');
            $(".in-title").html(
                '<span class="text-danger"><i class="bi bi-wifi"></i> You\'re offline now</span>');
            $(".in-text").text("Opps! Internet is disconnected.");
        }
    }, 1000);
</script>
