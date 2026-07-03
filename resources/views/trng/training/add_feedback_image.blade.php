<div class="modal-header bg-primary">
    <h5 class="modal-title text-white">{{ __('training.upload_feedback_image') }}</h5>
    <button type="button"
        class="btn-close btn-close-white"
        data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <form id="feedbackimageForm" enctype="multipart/form-data">
        @csrf

        {{-- hidden ids --}}
        <input type="hidden" name="training_id" value="{{ $training_id }}">
        <input type="hidden" name="employee_id" value="{{ $employee_id }}">

        <div class="row justify-content-center">
            <div class="col-md-12 text-center">

                <label class="mb-2 require">{{ __('training.feedback_report_image') }}</label>
                @if(!empty($employeeData?->fb_file_path))
                <a href="{{ asset('storage/' . $employeeData->fb_file_path) }}" target="_blank">
                    {{ __('training.view_feedback_image') }}
                </a>
                @endif


                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">

                        <div class="fileinput-preview img-thumbnail mx-auto"
                            data-trigger="fileinput"
                            style="width:200px;height:150px;">


                            <img src="{{ asset('assets/images/photo.png') }}">

                        </div>

                        {{-- BUTTONS --}}
                        <div class="mt-3">
                            <span class="btn-file">
                                <span class="btn btn-sm btn-primary fileinput-new">
                                    {{ __('training.upload_image_btn') }}
                                </span>
                                <span class="btn btn-sm btn-warning fileinput-exists">
                                    {{ __('training.change_btn') }}
                                </span>

                                <input type="file"
                                    name="feedback_image"
                                    class="form-control"
                                    accept="image/png,image/jpeg,image/jpg">
                            </span>
                        </div>

                        <span class="text-danger image_error" style="font-size:12px;"></span>

                    </div>
                </div>

            </div>
        </div>

        {{-- ACTION --}}
        <div class="text-center mt-4">
            <button type="button"
                id="uploadFeedbackImg"
                class="btn btn-primary">
                <i class="fa fa-upload"></i> {{ __('training.upload_btn') }}
            </button>
        </div>

    </form>
</div>
<script type="text/javascript">
    $(document).ready(function() {

        $("input[type='file']").on('change', function(event) {

            let file = event.target.files[0];

            if (file) {
                if (['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {

                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $(".fileinput-preview img").attr("src", e.target.result);
                    };
                    reader.readAsDataURL(file);

                } else {
                    $(this).val('');
                    Swal.fire("{{ __('common.error') }}", "{{ __('training.val_image_type_msg') }}", "error");
                }
            }
        });

        $("#feedbackimageForm").validate({
            ignore: [],
            rules: {
                feedback_image: {
                    required: true
                }
            },
            messages: {
                feedback_image: {
                    required: "{{ __('training.val_feedback_image_req') }}"
                }
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") === "feedback_image") {
                    $(".image_error").text(error.text());
                } else {
                    error.insertAfter(element);
                }
            }
        });


        $("#uploadFeedbackImg").on('click', function(e) {
            e.preventDefault();

            if (!$("#feedbackimageForm").valid()) return;

            let formData = new FormData(document.getElementById('feedbackimageForm'));

            $.ajax({
                url: "{{ admin_url('trng/training/save_feedback_image') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(resp) {
                    if (resp.status === true) {
                        Swal.fire({
                            title: "{{ __('common.created_success_msg') }}",
                            text: "{{ __('training.swal_feedback_upload_success') }}",
                            icon: "success",
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $('#feedbackModal').modal('hide');
                        location.reload();
                    } else {
                        $(".image_error").text(resp.message ?? "{{ __('training.swal_feedback_upload_fail') }}");
                    }
                },
                error: function(xhr) {
                    Swal.fire("{{ __('common.error') }}", "{{ __('training.swal_feedback_error') }}", "error");
                    console.error(xhr.responseText);
                }
            });
        });

    });
</script>