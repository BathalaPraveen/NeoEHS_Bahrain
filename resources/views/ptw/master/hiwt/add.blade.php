@extends('admin.layouts.layout')

@section('title', 'Add HIWP – Risk Control Measures')
@section('pageurl', admin_url('ptw/hiwt_list'))

@section('content')

<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item active">Add HIWP</li>
                </ol>
            </nav>
        </div>

        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-body">

                <!-- Header -->
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0">ADD HIWP – RISK CONTROL MEASURES</h5>
                        <div class="ms-auto">
                            <x-button-back href="{{ admin_url('ptw/hiwt_list') }}"></x-button-back>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Form -->
                <form method="POST" action="{{ admin_url('ptw/hiwt_submit') }}" id="HIWTAddForm">
                    @csrf

                    <div class="row g-3 border rounded p-3">

                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                Risk control measures <span class="text-danger">*</span>
                            </label>
                            <textarea name="precaution"
                                      id="precaution"
                                      class="form-control"
                                      placeholder="Enter Risk control measures"></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">
                                Required Status <span class="text-danger">*</span>
                            </label>
                            <select name="required_status" class="form-control select2">
                                <option value="">Select Mandatory</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                    </div>

                    <div class="text-center mt-4">
                        <x-button-submit />
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@stop
@push('script')
<script type="text/javascript" nonce="projectcab">

    /* =========================
       CKEDITOR (same pattern as example)
    ========================= */
    CKEDITOR.replace('precaution', {
        toolbar: [
            {
                name: 'basicstyles',
                items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
            },
            {
                name: 'paragraph',
                items: ['NumberedList', 'BulletedList']
            },
            {
                name: 'colors',
                items: ['TextColor']
            }
        ],
        height: 180
    });

    $.validator.addMethod("ckrequired", function(value, element) {
        var editorData = CKEDITOR.instances[element.id].getData()
            .replace(/<[^>]*>/gi, '')
            .replace(/&nbsp;/gi, '')
            .trim();

        return editorData.length > 0;
    }, "Risk control measures is required");
    $.validator.setDefaults({
        ignore: []
    });

    $(document).ready(function () {

        /* =========================
           FORM VALIDATION
        ========================= */
        $('#HIWTAddForm').validate({
            ignore: [],
            rules: {
                precaution: {
                    ckrequired: true,
                    minlength: 5
                },
                required_status: {
                    required: true
                }
            },
            messages: {
                precaution: {
                    required: "Risk control measures is required",
                    minlength: "Minimum 5 characters required"
                },
                required_status: {
                    required: "Select Required Status"
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.col-md-12, .col-md-4').append(error);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function (form) {
                CKEDITOR.instances['precaution'].updateElement();
                form.submit();
            }
        });

        /* =========================
           CKEDITOR CHANGE VALIDATION
        ========================= */
        CKEDITOR.instances['precaution'].on('change', function () {
            $('#precaution').valid();
        });

    });

</script>
@endpush
