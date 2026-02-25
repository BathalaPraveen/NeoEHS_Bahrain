@extends('admin.layouts.layout')
@section('title', 'Assignee List')
@section('pageurl', admin_url('trng/hse/assignview'))
@section('content')

<div class="main-content app-content">
    <div class="container-fluid">

        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Training Management</li>
                        <li class="breadcrumb-item" aria-current="page">HSE Induction Management</li>
                        <li class="breadcrumb-item active" aria-current="page">Assignee List</li>
                    </ol>
                </nav>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-header">
                            <div class="d-lg-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <h5 class="card-title">Assignee List</h5>
                                </div>
                                <div class="ms-auto">
                                    <x-button-back href="{{ admin_url('trng/hse/list') }}"></x-button-back>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="training_auto_id" id="training_auto_id" value="{{$tr_auto_id}}">

                        <div class="card-body">


                            <div class="table-responsive">
                                <table id="datatable-list"
                                    class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                    <thead class="thead-primary">
                                        <tr>
                                            <th>{{ __('common.sno') }}</th>
                                            <th>Induction ID</th>
                                            <th>Employee Name</th>
                                            <!-- <th>Passport Number</th> -->
                                            <th>Unit</th>
                                            <th>Designation</th>
                                            <th>Attendance</th>
                                            <th>{{ __('common.status') }}</th>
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

    <div class="modal fade" id="assessmentModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content" id="assessmentModalContent"></div>
        </div>
    </div>




    @stop
    @push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var firstTh = $('.datatable-list thead th:first');
            firstTh.removeClass('sorting_asc');
        });

        $(document).ready(function() {

            $(document).on('click', '.copy-link', function(e) {
                e.preventDefault();

                var url = $(this).data('url');

                var $temp = $('<input>');
                $('body').append($temp);
                $temp.val(url).select();
                document.execCommand('copy');
                $temp.remove();

                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Assessment link copied to clipboard.',
                    timer: 2000,
                    showConfirmButton: false
                });
            });

            $(document).on('click', '.open-upload-modal', function() {
                var employee_id = $(this).data('employee');
                var training_id = $(this).data('training');

                // DEBUG
                console.log('Employee:', employee_id, 'Training:', training_id);

                var url = '{{ admin_url('trng/induction/add_assessment_image')}}/' + employee_id + '/' + training_id;

                $.get(url, function(response) {
                    $('#assessmentModalContent').html(response);
                    $('#assessmentModal').modal('show');
                });
            });



        });

        $(function() {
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
                    ajax: "{{ admin_url('trng/hse/assignview/' . $tr_auto_id) }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        d.cont_company = $('#cont_company').val();
                        d.cont_location = $('#cont_location').val();
                        d.cont_unit = $('#cont_unit').val();
                        d.training_auto_id = $('#training_auto_id').val();

                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'tr_uni_id',
                        name: 'tr_uni_id',
                    },
                    {
                        data: 'employee_name',
                        name: 'employee_name',
                    },
                    // {
                    //     data: 'passport_number',
                    //     name: 'passport_number',
                    // },
                    {
                        data: 'unit_name',
                        name: 'unit_name',
                    },
                    {
                        data: 'design_name',
                        name: 'design_name',
                    },
                    {
                        data: 'attendence_status',
                        name: 'attendence_status',
                    },

                    {
                        data: 'status',
                        name: 'status',
                    },
                    {
                        data: 'action',
                        name: 'action',
                    }

                ],
                language: {
                    paginate: {
                        first: '<i title="{{ __('common.first ') }}" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                        last: '<i title="{{ __('common.last ') }}" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                        next: '<i title="{{ __('common.next ') }}" class="fa fa-angle-right" aria-hidden="true"></i>',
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
                        text: "{{ __('common.export')}}",
                        buttons: [{
                                extend: 'pdf',
                                text: "{{ __('common.pdf') }}",
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    cont_company = $('#cont_company').val();
                                    cont_location = $('#cont_location').val();
                                    cont_unit = $('#cont_unit').val();
                                    cont_dept = $('#cont_dept').val();
                                    training_auto_id = $('#training_auto_id').val();

                                    $(".dt-button").removeClass('processing');
                                    $('body').click();  
                                    window.location.href =
                                        "{{ admin_url('trng/hse/uniqueassignee/export/pdf') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&training_auto_id=' + training_auto_id;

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
                                    training_auto_id = $('#training_auto_id').val();



                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "{{ admin_url('trng/hse/uniqueassignee/export/excel') }}" +
                                        '?search=' + searchValue +
                                        '&cont_company=' + cont_company +
                                        '&cont_location=' + cont_location +
                                        '&cont_unit=' + cont_unit +
                                        '&cont_dept=' + cont_dept +
                                        '&training_auto_id=' + training_auto_id;

                                }
                            },
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": "{{ __('common.show') }} 10 {{ __('common.records') }}"
                    }
                ],
            });

            table.on('length.dt', function(e, settings, len) {
                var text = "{{ __('common.show') }} " + len + " {{ __('common.records') }}";
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
                table.draw();
            });
            $(document).on('click', '#resetform', function() {
                $('#formsearch .select2').val('');
                $('#formsearch .select2').trigger('change');
                setTimeout(function() {
                    table.draw();
                }, 150);
            });

        });
    </script>
    @endpush