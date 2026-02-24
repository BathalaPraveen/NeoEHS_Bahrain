@extends('admin.layouts.layout')
@section('title', 'Risk Matrix Master')
@section('pageurl', admin_url('risk_matrix/list'))
@section('content')
    <style>
        .custom-add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }
        .custom-add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }
        .modal {
    overflow: visible !important;
      }
      .error{
        color:red;
      }

    </style>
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
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Risk Matrix</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card mainCard">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Risk Matrix List</h5>
                                        </div>
                                        <div class="ms-auto">
                                                {{-- @if (CheckUserPermission('add')) --}}
                                                      <button class=" add popupwindow btn custom-add-btn" data-bs-toggle="modal"
                                                data-bs-target="#add">{{ __('common.add') }}</button>
                                                {{-- @endif --}}
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="table-responsive">
                                    <table id="datatable-list"
                                        class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                        <thead class="thead-primary">
                                            <tr>
                                                <th>{{ __('common.sno') }}</th>
                                                <th>Severity Rating</th>
                                                <th>Likelihood Rating</th>
                                                <th>Risk Rating</th>
                                                <th>Color Code</th>
                                                <th>{{ __('common.created_date') }}</th>
                                                <th>{{ __('common.action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="add" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true"  data-bs-backdrop="static">
                <div class="modal-dialog bg-transparent">
                    <div class="modal-content bg-white">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title" id="addLabel">Add Risk Matrix</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                     <div class="modal-body">
                        <form action="{{ admin_url('risk_matrix/add/submit') }}" method="POST" id="risk_matrix_add_form">
                            @csrf

                            <!-- Severity & Likelihood -->
                            <div class="row mb-3">
                                <div class="col-md-6 form-input">
                                    <label class="form-label require">Severity</label>
                                    <select name="severity" id="SEVERITY" class="form-control select2" required style="width:100%">
                                        <option value="">Select Severity</option>
                                        @foreach ($severity as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 form-input">
                                    <label class="form-label require">Likelihood</label>
                                    <select name="likelihood" id="LIKELIHOOD" class="form-control select2" required style="width:100%">
                                        <option value="">Select Likelihood</option>
                                        @foreach ($likelihood as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Risk Rate & Color -->
                            <div class="row mb-3">
                                <div class="col-md-6 form-input">
                                    <label class="form-label require">Risk Rate</label>
                                    <input type="text"
                                        name="risk_rate"
                                        id="RISK_RATE"
                                        class="form-control"
                                        readonly>
                                </div>

                                <div class="col-md-6 form-input">
                                    <label class="form-label require">Choose Color Code</label><br>
                                    <input type="color"
                                        name="risk_level_col_code"
                                        id="COLOR_CODE"
                                        required
                                        value="#000000">
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="row">
                                <div class="col-12 text-end">
                                    <x-button-submit class="submit"></x-button-submit>
                                </div>
                            </div>
                        </form>
                    </div>


                    </div>
                </div>
            </div>
            <!-- Edit Modal -->
            <!-- Edit Risk Matrix Modal -->
            <div class="modal fade" id="editRiskModal" tabindex="-1" aria-labelledby="editRiskLabel" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog bg-transparent">
                    <div class="modal-content bg-white">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title" id="editRiskLabel">Edit Risk Matrix</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <form action="{{ admin_url('risk_matrix/edit/submit') }}" method="POST" id="risk_matrix_edit_form">
                                @csrf

                                <input type="hidden" name="risk_rate_auto_id" id="EDIT_ID">

                                <!-- Severity & Likelihood -->
                                <div class="row mb-3">
                                    <div class="col-md-6 form-input">
                                        <label class="form-label require">Severity</label>
                                        <select name="severity" id="EDIT_SEVERITY" class="form-control select2" required style="width:100%">
                                            @foreach ($severity as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 form-input">
                                        <label class="form-label require">Likelihood</label>
                                        <select name="likelihood" id="EDIT_LIKELIHOOD" class="form-control select2" required style="width:100%">
                                            @foreach ($likelihood as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Risk Rate & Color -->
                                <div class="row mb-3">
                                    <div class="col-md-6 form-input">
                                        <label class="form-label require">Risk Rate</label>
                                        <input type="text" name="risk_rate" id="EDIT_RISK_RATE" class="form-control" readonly>
                                    </div>

                                    <div class="col-md-6 form-input">
                                        <label class="form-label require">Choose Color Code</label><br>
                                        <input type="color" name="risk_level_col_code" id="EDIT_COLOR_CODE" required>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="row">
                                    <div class="col-12 text-end">
                                        <x-button-submit class="submit"></x-button-submit>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            </div>
            </div>
        @stop
        @push('script')
            <script type="text/javascript">
                $(document).ready(function() {
                    var firstTh = $('.datatable-list thead th:first');
                    firstTh.removeClass('sorting_asc');
                });

                    function initSelect2(modalId) {
                        $(modalId).find('.select2').select2({
                            dropdownParent: $(modalId),
                            width: '100%'
                        }).on('change', function () {
                            $(this).valid(); // 🔥 trigger validation
                        });
                    }


                    $('#add').on('shown.bs.modal', function () {
                        initSelect2('#add');
                    });

                    $('#editRiskModal').on('shown.bs.modal', function () {
                        initSelect2('#editRiskModal');
                    });


                $(document).on('change', '#SEVERITY, #LIKELIHOOD', function () {
                    let severity   = $('#SEVERITY').val();
                    let likelihood = $('#LIKELIHOOD').val();

                    if (severity && likelihood) {
                        $('#RISK_RATE').val(severity * likelihood);
                    } else {
                        $('#RISK_RATE').val('');
                    }
                });

                $(document).on('change', '#EDIT_SEVERITY, #EDIT_LIKELIHOOD', function () {
                    let editseverity   = $('#EDIT_SEVERITY').val();
                    let editlikelihood = $('#EDIT_LIKELIHOOD').val();

                    if (editseverity && editlikelihood) {
                        $('#EDIT_RISK_RATE').val(editseverity * editlikelihood);
                    } else {
                        $('#EDIT_RISK_RATE').val('');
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
                            url: "{{ admin_url('risk_matrix/list') }}",
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            // data: function(d) {

                            // }
                        },
                        columns: [{
                                data: 'DT_RowIndex',
                                orderable: false,
                                searchable: true,
                            },
                            {
                                data: 'severity',
                                name: 'severity',
                            },
                            {
                                data: 'likelihood',
                                name: 'likelihood',
                            },
                            {
                                data: 'risk_rate',
                                name: 'risk_rate',
                            },
                           {
                                data: 'risk_level_col_code',
                                name: 'risk_level_col_code',
                                render: function (data, type, row) {
                                    if (!data) return '';
                                    return `
                                        <div style="
                                            background-color:${data};
                                            width:91%;
                                            height:20px;
                                        "></div>
                                    `;
                                }
                            },
                            {
                                data: 'created_at',
                                name: 'created_at',
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                            },
                        ],
                        language: {
                            paginate: {
                                first: '<i title="{{ __('common.first') }}" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                                last: '<i title="{{ __('common.last') }}" title="Next" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                                next: '<i title="{{ __('common.next') }}" class="fa fa-angle-right" aria-hidden="true"></i>',
                                previous: '<i title="{{ __('common.previous') }}" class="fa fa-angle-left" aria-hidden="true"></i>',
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
                                text: '{{ __('common.export') }}',
                                buttons: [{
                                        extend: 'pdf',
                                        text: '{{ __('common.pdf') }}',
                                        action: function(e, dt, button, config) {
                                            var searchValue = $('#datatable-list_filter input').val();
                                            $(".dt-button").removeClass('processing');
                                            $('body').click();
                                            window.location.href =
                                                "{{ admin_url('risk_matrix/export/pdf') }}" +
                                                '?search=' + searchValue;
                                        }
                                    },
                                    {
                                        extend: 'excel',
                                        text: '{{ __('common.excel') }}',
                                        action: function(e, dt, button, config) {
                                            var searchValue = $('#datatable-list_filter input').val();
                                            $(".dt-button").removeClass('processing');
                                            $('body').click();
                                            window.location.href =
                                                "{{ admin_url('risk_matrix/export/excel') }}" +
                                                '?search=' + searchValue;
                                        }
                                    },
                                ]
                            },
                            {
                                "extend": 'pageLength',
                                "text": '{{ __('common.show') }} 10 {{ __('common.records') }}'
                            }
                        ],
                    });
                    table.on('length.dt', function(e, settings, len) {
                        var text = '{{ __('common.show') }} ' + len + ' {{ __('common.records') }}';
                        $('.buttons-page-length').find('span').text(text);
                    });
                    $(document).on('click', '#searchform', function() {
                        table.draw();
                    });
                    $(document).on('click', '#resetform', function() {
                        $('#formsearch .single-select').val('');
                        $('#formsearch .single-select').trigger('change');
                        setTimeout(function() {
                            table.draw();
                        }, 150);
                    });
                });
                $(document).ready(function() {
                    function validateForms(formId) {

                        $(formId).validate({
                            rules: {
                                severity: {
                                    required: true
                                },
                                likelihood: {
                                    required: true
                                },
                            },
                            messages: {
                                severity: {
                                    required: "Severity is required",
                                },
                                likelihood: {
                                    required: "Likelihood is required",
                                },
                            },
                            errorElement: 'span',
                            errorPlacement: function(error, element) {
                                error.addClass('invalid-feedback');
                                element.closest('.form-input').append(error);
                            },
                            highlight: function(element) {
                                $(element).addClass('is-invalid');
                            },
                            unhighlight: function(element) {
                                $(element).removeClass('is-invalid');
                            },
                            submitHandler: function(form) {
                                form.submit();
                            }
                        });
                    }
                    validateForms("#risk_matrix_add_form");
                    validateForms("#edit_risk_master");
                });
              $(document).on("click", ".edit-btn", function () {

                    let id = $(this).data("id");

                    $.ajax({
                        url: "{{ admin_url('risk_matrix/edit') }}/" + id,
                        type: "GET",
                        dataType: "json",
                        success: function (response) {

                            if (response.success) {

                                $("#EDIT_ID").val(response.data.risk_rate_auto_id);

                                $("#EDIT_SEVERITY").val(response.data.severity).trigger('change');
                                $("#EDIT_LIKELIHOOD").val(response.data.likelihood).trigger('change');

                                $("#EDIT_RISK_RATE").val(response.data.risk_rate);
                                $("#EDIT_COLOR_CODE").val(response.data.risk_level_col_code);

                                $("#editRiskModal").modal("show");

                            } else {
                                alert("Data not found!");
                            }
                        },
                        error: function () {
                            alert("Error fetching data.");
                        }
                    });
                });

            </script>
        @endpush
