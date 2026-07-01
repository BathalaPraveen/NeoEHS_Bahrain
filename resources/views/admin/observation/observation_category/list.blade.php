@extends('admin.layouts.layout')
@section('title', __('observation.bbs_cat'))
@section('pageurl', admin_url('observation_category/list'))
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

                            <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('observation.hse_cat') }}</li>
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
                                            <h5 class="card-title">{{ __('observation.hse_cat_list') }}</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <button class=" add popupwindow btn custom-add-btn" data-bs-toggle="modal"
                                                  data-bs-target="#add">{{ __('common.add') }}</button>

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
                                                <th>{{ __('observation.hse_cat_id') }}</th>
                                                <th>{{ __('observation.bbs_cat') }}</th>
                                                <th>{{ __('common.created_date') }}</th>
                                                <th>{{ __('common.action') }}</th>
                                        </thead>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




     <div class="modal fade" id="add" tabindex="-1" aria-labelledby="addLabel" aria-hidden="true">
        <div class="modal-dialog bg-transparent">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">{{ __('observation.add_hse') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('observation_category/add/submit') }}" method="POST"
                        id="observation_category">
                        @csrf
                        <div class="mb-3">
                            <div class="form-group form-input mb-2">
                                <label class="form-label require">{{ __('observation.hse_cat') }}</label>
                                <input type="text" name="hse_cat" id="hse_cat" class="form-control"
                                    placeholder="{{ __('observation.enter_hse') }}">
                            </div>
                            <div class="form-group form-input mb-2">
                                <label class="form-label">{{ __('observation.hse_cat_des') }}</label>
                                <input type="text" name="hse_cat_desc" id="hse_cat_desc" class="form-control"
                                    placeholder="{{ __('observation.enter_hse_des') }}">
                            </div>
                        </div>
                        <div class="submit-button" style="text-align: right;">
                            <x-button-submit class="submit"></x-button-submit>
                            <!-- <x-button-reset class=""></x-button-reset> -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-white">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="addLabel">{{ __('observation.edit_hse') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ admin_url('observation_category/update') }}" method="POST"
                        id="edit_observation_category">
                        @csrf
                        <input type="hidden" name="hse_id" id="edit_id">
                        <div class="mb-2">
                            <label class="form-label require">{{ __('observation.hse_cat') }}</label>
                            <input type="text" name="hse_cat" id="edit_hse_cat" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">{{ __('observation.hse_cat_des') }}</label>
                            <input type="text" name="hse_cat_desc" id="edit_hse_cat_desc" class="form-control">
                        </div>
                        <div class="submit-button" style="text-align: right;">
                            <x-button-submit class="submit"></x-button-submit>
                        </div>
                    </form>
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
                    url: "{{ admin_url('observation_category/list') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {}
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: true,
                    },
                    {
                        data: 'hse_un_id',
                        name: 'hse_un_id',
                    },
                    {
                        data: 'hse_cat',
                        name: 'hse_cat',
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
                                        "{{ admin_url('observation_category/export/pdf') }}" +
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
                                        "{{ admin_url('observation_category/export/excel') }}" +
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
            /* Delete Record */

        });


        $(document).ready(function() {


            function validateForms(formId) {
                            $.validator.addMethod(
                    "pattern",
                    function (value, element, regex) {
                        if (this.optional(element)) {
                            return true;
                        }
                        return regex.test(value);
                    },
                    "Invalid format"
                );
                $(formId).validate({
                    rules: {
                        hse_cat: {
                            required: true,
                            minlength: 3,
                            maxlength: 100,
                            pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                            remote: {
                            url: "{{ admin_url('observation_category/unique')}}",
                            type: 'post',
                             data: {
                                hse_cat: function() {
                                    return $('#hse_cat').val();
                                },
                                edit_hse_cat: function() {
                                    return $('#edit_hse_cat').val();
                                },
                                edit_id: function() {
                                    return $('#edit_id').val();
                                },
                                _token: '{{ csrf_token() }}'

                            }
                        }
                        },
                        // hse_cat_desc: {
                        //     required: true,
                        //     minlength: 3,
                        //     maxlength: 100,
                        //     pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        // },
                    },
                    messages: {
                        hse_cat: {
                            required: "{{ __('observation.hse_req') }}",
                              minlength: "{{ __('common.minchar') }}",
                            maxlength: "{{ __('common.maxchar') }}",
                            pattern: "{{ __('common.first_three_char') }}",
                            remote: "{{ __('observation.bbs_cat_exits') }}"

                        },
                        // hse_cat_desc: {
                        //     required: "HSE Category Description is required",
                        //     minlength: "Minimum 3 characters required",
                        //     maxlength: "Maximum 100 characters allowed",
                        //     pattern: "The first three characters must be alphanumeric.",
                        // },
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.mb-2').append(error);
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
            validateForms("#observation_category");
            validateForms("#edit_observation_category");
        });

        $(document).on("click", ".edit-btn", function() {
            let id = $(this).data("id");
            $.ajax({
                url: "{{ admin_url('observation_category/edit') }}/" + id,
                type: "GET",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $("#edit_id").val(response.encrypted_id);
                        $("#edit_hse_cat").val(response.data.hse_cat);
                        $("#edit_hse_cat_desc").val(response.data.hse_cat_desc);
                        $("#editModal").modal("show");
                    } else {
                       alert("{{ __('common.data_not_found') }}");
                    }
                },
                error: function() {
                     alert("{{ __('common.er_fet_data') }}");
                }
            });
        });
    </script>
@endpush
