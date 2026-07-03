@extends('admin.layouts.layout')
@section('title', __('training.question_add'))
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
            "{{ __('training.val_invalid_format') }}"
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
                    required: "{{ __('administration.compname_req') }}",
                },
                location_name: {
                    required: "{{ __('administration.location_name_req') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "{{ __('training.val_max_20_chars') }}",
                    pattern: "{{ __('common.first_three_char') }}",
                    remote: "{{ __('common.loc_name_unique') }}"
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