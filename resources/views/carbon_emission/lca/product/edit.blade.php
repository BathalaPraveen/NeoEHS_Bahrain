@extends('admin.layouts.layout')
@section('title', __('carbon.product_edit'))
@section('pageurl', admin_url('carbon/lca/product/list'))
@section('content')
 <div class="main-content app-content">
        <div class="container-fluid">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>

                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.carbon_emission') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.lca') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.master') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('carbon.product') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('carbon.product_edit') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">

                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('carbon.product_edit') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('carbon/lca/product/list') }}"></x-button-back>

                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="productedit" novalidate method="POST"
                                    action="{{ admin_url('carbon/lca/product/edit/submit') }}" autocomplete="off">
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf
                                        <input type="hidden" name="id" id="id" value="{{ encryptId($product->id) }}">

                                            <div class="row">
                                                <div class="col-md-4 mb-3 mt-2">
                                                    <div class="form-group form-input">
                                                             <label class="form-label require">{{ __('carbon.uom_name') }}</label>
                                                        <select name="uom_id" id="uom_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('carbon.select_uom') }}</option>
                                                            @foreach ($uomList as $uom)
                                                            <option @if ($product->uom_id == $uom->id) selected @endif value="{{ encryptId($uom->id) }}">
                                                                {{ $uom->uom }}</option>
                                                            @endforeach
                                                        </select>
                                                        <span class="invalid-feedback" id="uom_error"></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mb-3 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('carbon.product_name') }}</label>
                                                        <input type="text" name="product" id="product"
                                                            class="form-control" placeholder="{{ __('carbon.enter_product_name') }}"  value="{{ $product->product }}">
                                                        <span class="invalid-feedback" id="product_error"></span>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                        <div class="row card-bottom d-flex">
                                            <div class="col-12 mb-3 text-end">
                                                <hr>
                                                <x-button-reset class=""></x-button-reset>
                                                <x-button-submit></x-button-submit>
                                            </div>
                                        </div>


                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>
    </div>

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
             $.validator.addMethod("pattern", function(value, element, param) {
            if (this.optional(element)) return true;
            if (typeof param === "string") param = new RegExp(param);
            return param.test(value);
        }, "Invalid format.");

            $(document).on('click', '#resetform', function() {
                $('#productedit .select2').val('');
                $('#productedit .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });
            $('#productedit').validate({
                rules: {
                    uom_id: {
                        required: true,
                    },
                    product: {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        remote: {
                            url: "{{ admin_url('carbon/lca/product/unique') }}",
                            type: 'post',
                            data: {
                                _token: "{{ csrf_token() }}",
                                product: function() {
                                    return $('#product').val();
                                },
                                uom_id: function() {
                                    return $('#uom_id').val();
                                },
                                id: function() {
                                    return $('#id').val();
                                },
                            }
                        }
                    },

                },
                messages: {
                    uom_id: {
                        required: "{{ __('carbon.uom_required') }}",
                    },
                    product: {
                        required: "{{ __('carbon.product_required') }}",
                        minlength: "{{ __('common.validate_min_length') }}",
                        maxlength: "{{ __('carbon.max_20_characters') }}",
                        pattern: "{{ __('carbon.product_pattern') }}",
                        remote: "{{ __('carbon.product_already_exists') }}"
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
                    validator.errorList.forEach(function(error) {
                    });
                }
            });
        });
</script>
@endpush