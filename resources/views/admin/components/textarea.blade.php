<style>
    .note-modal-content label {
        color: #000;
        font-size: 13px;
        font-weight: 550;
    }

    .note-editor .note-toolbar .note-color-all .note-dropdown-menu,
    .note-popover .popover-content .note-color-all .note-dropdown-menu {
        min-width: 347px;
    }

    .note-modal-footer {
        height: 50px;
    }

    [aria-label="Help"] .note-modal-footer {
        display: none;
    }
</style>
<script>
    $('#{{ $textarea }}').summernote({
        height: 200,
        toolbar: [
            ["style", ["style"]],
            ["font", ["bold", "underline", "clear"]],
            ["para", ["ul", "ol", "paragraph"]],
            ["color", ["color"]],
            ["table", ["table"]],
            ["insert", ["link", "picture", "video"]],
            ["view", ["fullscreen", "codeview", "help"]],
        ],
        callbacks: {
            onImageUpload: function(files, editor, welEditable) {
                // uploadImage(files[0], editor, welEditable);
                var $files = $(files);
                var $this = $(this);
                $files.each(function() {
                    let image = this;
                    var formdata = new FormData();
                    formdata.append("image", image);
                    $.ajax({
                        data: formdata,
                        type: "POST",
                        url: "{{ route('editor-image') }}",
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function(url) {
                            $this.summernote('insertImage', url,
                                function($image) {});
                        },
                        error: function(xhr, ajaxOptions, thrownError) {
                            if (xhr.responseText) {
                                toastr.error(xhr.responseText, 'Inconceivable!')
                            } else {
                                console.error("<div>Http status: " + xhr.status + " " +
                                    xhr.statusText + "</div>" +
                                    "<div>ajaxOptions: " + ajaxOptions + "</div>" +
                                    "<div>thrownError: " + thrownError + "</div>");
                            }
                        }
                    });
                });
            }
        }
    });

    function uploadImage(file, editor, welEditable) {
        let formdata = new FormData();
        formdata.append("image", file);
        console.log("Helo")
        $.ajax({
            url: "{{ route('editor-image') }}",
            type: 'POST',
            data: formdata,
            cache: false,
            contentType: false,
            processData: false,
            success: function(url) {
                editor.insertImage(welEditable, url);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
