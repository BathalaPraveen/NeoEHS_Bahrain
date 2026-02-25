@extends('admin.layouts.layout')
@section('title', 'Add Questions')
@section('pageurl', admin_url('trng/question/list'))
@section('content')





    

@stop
@push('script')
<script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(function() {
        $.validator.addMethod(
            "pattern",
            function(value, element, regex) {
                if (this.optional(element)) {
                    return true;
                }
                return regex.test(value);
            },
            "Invalid format"
        );
        $(document).on('click', '#resetform', function() {
            $('#locationadd .select2').val('');
            $('#locationadd .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $('#locationadd').validate({
            rules: {
                company_id: {
                    required: true,
                },
                location_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                    remote: {
                        url: "{{ admin_url('location/unique') }}",
                        type: 'post',
                        data: {
                            _token: "{{ csrf_token() }}",
                            location_name: function() {
                                return $('#location_name').val();
                            },
                            company_id: function() {
                                return $('#company_id').val();
                            },
                        }
                    }
                },

            },
            messages: {
                company_id: {
                    required: "{{ __('Company Name is Required') }}",
                },
                location_name: {
                    required: "{{ __('Location Name is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "Maximum Characters should not exceed 20",
                    pattern: "The first three characters must be alphanumeric.",
                    remote: "{{ __('Location Name should be unique') }}"
                },

            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form) {
                form.submit();

            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
@endpush