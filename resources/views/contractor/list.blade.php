@extends('admin.layouts.layout')
@section('title', __('administration.contractor_list'))
@section('pageurl', admin_url('contractor/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('administration.contractor_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('administration.contractor_list') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="{{ $company }}">
            <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="{{ $unit }}">
            <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="{{ $location }}">
            <input type="hidden" class="" name="dashboard_department" id="dashboard_department"
                value="{{ $department }}">

            <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                value="{{ $start_date }}">
            <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                value="{{ $end_date }}">
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-body">

                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">

                                    <div class="position-relative">
                                        <h5 class="card-title">{{ __('administration.contractor_list') }}</h5>
                                    </div>

                                    <div class="ms-auto">
                                         <x-button-filter dataId="" class="search me-1"
                                            href=""></x-button-filter>
                                        <x-button-add href="{{ admin_url('contractor/add') }}" dataId=""
                                            class=""></x-button-add>

                                    </div>

                                </div>
                            </div>

                            <div id="search" class="collapse">
                                <form action="" id="formsearch">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3 mb-3 form-input">
                                                <label for="cont_company"
                                                    class="form-label">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>
                                                    @foreach ($companyList as $company)
                                                        <option value="{{ encryptId($company->id) }}">
                                                            {{ $company->company_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-3 mb-3 form-input">
                                                <label for="cont_location"
                                                    class="form-label">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location"
                                                    class="form-control select 2" style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3 mb-3 form-input">
                                                <label for="cont_unit"
                                                    class="form-label">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3 mb-3 form-input">
                                                <label for="cont_dept"
                                                    class="form-label">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class="form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3 mb-3 form-input">
                                                <label class="form-label">{{ __('common.start_date') }}</label>
                                                <input type="text" name="start_date" id="start_date"
                                                    class="form-control start_date dates">
                                            </div>

                                            <div class="col-md-3 mb-3 form-input">
                                                <label class="form-label">{{ __('common.end_date') }}</label>
                                                <input type="text" name="end_date" id="end_date"
                                                    class="form-control end_date dates">
                                            </div>
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <x-button-search></x-button-search>
                                            <x-button-reset></x-button-reset>
                                        </div>

                                    </div>
                                </form>
                            </div>

                            <hr>
                            <hr>

                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>{{ __('common.contract_id') }}</th>
                                            <th>{{ __('common.contract_name') }}</th>
                                            <th>{{ __('common.company_name') }}</th>
                                            <th>{{ __('common.unit_name') }}</th>
                                            <th>{{ __('common.loc_name') }}</th>
                                            <th>{{ __('common.dept_name') }}</th>
                                            <th>{{ __('common.status') }}</th>
                                            <th>{{ __('common.created_at') }}</th>
                                            <th>{{ __('common.action') }}</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


 <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-light modal-lg-custom">
                <div class="modal-header btn-primary">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('administration.activate_deactivate_contractor') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="regForm" action="{{ admin_url('contractor/password') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" id="model_user_id_hidden" value="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_id">{{ __('common.contract_id') }}</label>
                                    <input type="text" name="emp_id" id="model_emp_id" class="form-control" value=""
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_name">{{ __('common.contract_name') }}</label>
                                    <input type="text" name="emp_name" id="model_emp_name" class="form-control"
                                        readonly>
                                </div>
                            </div>
                              <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="mail">{{ __('common.email') }}</label>
                                    <input type="text" name="mail" id="model_emp_mail" class="form-control"
                                        readonly>
                                </div>
                            </div>
                             <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="mobile">{{ __('common.ph_num') }}</label>
                                    <input type="text" name="mobile" id="model_emp_mobile" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="status">{{ __('common.status') }}</label>
                                    <button type="button" id="model_status_button" class="btn form-control"
                                        style=" border-radius: 7px;"> {{ __('common.status') }}</button>
                                </div>
                            </div>
                        </div>
                        <div id="passwordFields" class="row d-none">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="password">{{ __('common.new_password') }}</label>
                                    <input type="password" name="password" id="password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="confirm_password">{{ __('common.confirm_new_password') }}</label>
                                    <input type="password" name="confirm_password" id="confirm_password"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex justify-content-left">
                                <button type="submit"
                                    style="border-radius: 7px;" name="action"
                                    value="change_password" class="btn btn-primary">{{ __('common.submit') }}</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-left col-md-4 gap-2 mx-auto">
                           <div class="text-center mt-3">
                                <button type="submit"
                                    name="action"
                                    value="activate"
                                    id="activate"
                                    class="btn btn-success"
                                    style="border-radius:7px; font-size:14px;">
                                    {{ __('common.activate') }} {{ __('administration.contractor_label') }}
                                </button>
                            </div>
                            <button type="submit" style="border-radius: 7px; padding: 3px 6px; font-size: 14px;" name="action" value="deactivate"
                                id="deactivate" class="btn btn-danger custom-button">
                                {{ __('common.deactivate') }} {{ __('administration.contractor_label') }}
                            </button>
                            <button type="submit" style="border-radius: 7px; padding: 3px 6px; font-size: 14px;" name="action" value="password"
                                id="changePasswordButton" class="btn btn-warning custom-button">
                                {{ __('common.change_passw') }}
                            </button>
                        </div>
                        @if ($errors->any())
                        <div class="alert alert-danger mt-3">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

@stop

@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });
        $('#start_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });

        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true
        });
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_loc') }}');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                $('#cont_location').trigger('change.');
            }
        });
        $(document).on('change', '#cont_location', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_unit') }}');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                $('#cont_unit').trigger('change.');
            }
        });
        $(document).on('change', '#cont_unit', function() {
            var unitId = $(this).val();
            if (unitId) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list') }}/" + unitId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                        $.each(data, function(index, department) {
                            $('#cont_dept').append(
                                '<option value="' + department.id + '">' + department.name +
                                '</option>'
                            );
                        });
                        $('#cont_dept').trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching departments:", status, error);
                        alert('{{ __('common.er_fet_dep') }}');
                    },
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                $('#cont_dept').trigger('change');
            }
        });


        $(function() {
            /* Datatable */
            var table = $('.datatable-list').DataTable({
                autoWidth: false,
                responsive: true,
                processing: false,
                serverSide: true,
                searching: true,
                ordering: true,
                stateSave: true,
                dom: 'Bfrtip',
                layout: {
                    top2Start: 'buttons',
                    top2End: {
                        search: {
                            placeholder: ''
                        }
                    },
                    topStart: '',
                    topEnd: '',
                    bottomStart: '',
                    bottomEnd: '',
                    bottom2Start: 'info',
                    bottom2End: 'paging'
                },
                ajax: {
                    url: "{{ admin_url('contractor/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_location = $('#cont_location').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.cont_dept = $('#cont_dept').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                        d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_department = $('#dashboard_department').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'cont_id',
                        name: 'cont_id'
                    },
                    {
                        data: 'cont_name',
                        name: 'cont_name'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'unit_name',
                        name: 'unit_name'
                    },
                    {
                        data: 'location_name',
                        name: 'location_name'
                    },
                    {
                        data: 'department_name',
                        name: 'department_name'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                     {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                    },
                ],
                language: {
                    paginate: {
                        first: '<i title="{{ __('common.first') }}" class="fa fa-angle-double-left"></i>',
                        last: '<i title="{{ __('common.last') }}" class="fa fa-angle-double-right"></i>',
                        next: '<i title="{{ __('common.next') }}" class="fa fa-angle-right"></i>',
                        previous: '<i title="{{ __('common.previous') }}" class="fa fa-angle-left"></i>',

                    },
                    "info": "{{ __('common.dt_info') }}",
                    "infoEmpty": "{{ __('common.dt_infoEmpty') }}",
                    "infoFiltered": "{{ __('common.dt_infoFiltered') }}",
                },
                aLengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                buttons: [{
                        extend: 'collection',
                        text: "{{ __('common.export') }}",
                        buttons: [{
                                extend: 'pdf',
                                text: "{{ __('common.pdf') }}",
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    status = $('#status').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('contractor/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_department=' + dashboard_department +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date;
                                }
                            },
                            {
                                extend: 'excel',
                                text: "{{ __('common.excel') }}",
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    status = $('#status').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                    dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('contractor/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_department=' + dashboard_department +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date;
                                }
                            }
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": "{{ __('common.show') }} 10 {{ __('common.records') }}"
                    }
                ]

            });
            table.on('length.dt', function(e, settings, len) {
                var text = "{{ __('common.show') }} " + len + "{{ __('common.records') }}";
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
                table.draw();
            });
            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('');
                $('#formsearch .select2').trigger('change');
                $('#formsearch .dates').val('');
                $('#formsearch .dates').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });

        $(document).on('click', '.emplStatus', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var employeeId = url.split('/').pop();

            $.ajax({
                url: '{{admin_url('contractor/getContractor')}}',
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: employeeId,
                },
                success: function(response) {
                    $('#model_emp_id').val(response.cont_id);
                    $('#model_emp_name').val(response.cont_name);
                    $('#model_emp_mail').val(response.cont_email_id);
                    $('#model_emp_mobile').val(response.cont_phone_no);
                    $('#model_user_id_hidden').val(response.user_id);
                    var statusButton = $('#model_status_button');
                    if (response.status == 1) {
                        statusButton.text('{{ __('common.pending') }}').removeClass('btn-success btn-danger').addClass('btn-warning');
                        $('#regForm button[name="action"][value="activate"]').removeClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').addClass('d-none');
                        $('#changePasswordButton').addClass('d-none');
                    } else if (response.status == 2) {
                        statusButton.text('{{ __('common.activated') }}').removeClass('btn-warning btn-danger').addClass('btn-success');
                        $('#regForm button[name="action"][value="activate"]').addClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').removeClass('d-none');
                        $('#changePasswordButton').removeClass('d-none');
                    } else if (response.status == 3) {
                        statusButton.text('{{ __('common.deactivated') }}').removeClass('btn-warning btn-success').addClass('btn-danger');
                        $('#regForm button[name="action"][value="activate"]').removeClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').addClass('d-none');
                        $('#changePasswordButton').addClass('d-none');
                    }
                    $('#exampleModal').modal('show');
                },
                error: function() {
                    alert('{{ __('common.something_went_wrong') }}');
                }
            });
        });
         $(function() {
                $('#changePasswordButton').on('click', function(event) {
                    event.preventDefault();
                    $('#passwordFields').toggleClass('d-none');
                    if ($('#passwordFields').hasClass('d-none')) {
                        $(this).text('{{ __('common.change_passw') }}');
                    } else {
                        $(this).text('{{ __('common.hide_password_fields') }}');
                    }
                });
                $('#regForm').validate({
                    rules: {
                        password: {
                            required: function() {
                                return $('#passwordFields').is(':visible');
                            },
                            minlength: 6,
                        },
                        confirm_password: {
                            required: function() {
                                return $('#passwordFields').is(':visible');
                            },
                            equalTo: "#password"
                        }
                    },
                    messages: {
                        password: {
                            required: "{{ __('common.password_req') }}",
                            minlength: "{{ __('common.password_must_6char') }}"
                        },
                        confirm_password: {
                            required: "{{ __('common.conf_password_req') }}",
                            equalTo: "{{ __('common.password_not_match') }}"
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.form-group').append(error);
                    },
                    highlight: function(element, errorClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass) {
                        $(element).removeClass('is-invalid');
                    },
                    onkeyup: false,
                    onfocusout: function(element) {
                        $(element).valid();
                    },
                    submitHandler: function(form, event) {
                        let action = $(document.activeElement).attr('value');
                        if (action === 'change_password') {
                            if (!$('#passwordFields').is(':visible')) {
                                event.preventDefault();
                                return;
                            }
                        }
                        form.submit();
                    }
                });
            });

        $(document).on('click', '#activate', function(e) {
            e.preventDefault();
            var title = '{{ __('administration.do_you_want_activate_contractor') }}';
            var text = '{{ __('common.yes') }}';
            var btncolor = '#dc3545';
            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    var id = $('#model_emp_id').val();
                    var login_id = $('#model_user_id_hidden').val();
                    $.ajax({
                        url: "{{ url('contractor/activate') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            console.log(response);
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            location.reload();
                            table.draw();
                        },
                        error: function(data) {
                            let msg = "{{ __('common.something_went_wrong') }}";

                            if (data.responseJSON && data.responseJSON.msg) {
                                msg = data.responseJSON.msg;
                            }
                            Swal.fire({
                                    icon: "error",
                                    title: "{{ __('common.error') }}",
                                    text: msg
                                });
                        }

                    });
                } else if (result.isDenied) {
                    Swal.fire('{{ __('common.something_went_wrong') }}', '', 'info');
                }
            });
        });

         $(document).on('click', '#deactivate', function(e) {
            e.preventDefault();
            var title = '{{ __('administration.do_you_want_deactivate_contractor') }}';
            var text = '{{ __('common.yes') }}';
            var btncolor = '#dc3545';
            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    var id = $('#model_emp_id').val();
                    var login_id = $('#model_user_id_hidden').val();
                    $.ajax({
                        url: "{{ url('contractor/Deactivate') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            location.reload();
                            table.draw();
                        },
                        error: function(data) {
                            if (data.status === 406 && data.responseJSON.msg === 'module_exits') {
                                Swal.fire({
                                    icon: 'error',
                                    title: '{{ __('common.error') }}',
                                    text: '{{ __('administration.contractor_activation_failed') }}',
                                });
                            } else {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('{{ __('common.something_went_wrong') }}', '', 'info');
                }
            });
        });
        });

    </script>
@endpush