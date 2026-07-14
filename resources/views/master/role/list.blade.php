@extends('admin.layouts.layout')
@section('title', __('common.user_role_list'))
@section('pageurl', admin_url('administration/role/list'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.oper_mang') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.access_control') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('common.user_role') }}</li>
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
                                        <h5 class="card-title">{{ __('administration.role_list') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-add href="{{ admin_url('administration/role/add') }}" dataId=""
                                            class=""></x-button-add>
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
                                            <th>{{ __('administration.role_id') }}</th>
                                            <th>{{ __('administration.role_name') }}</th>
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
</div>
@stop
@push('script')
<script type="text/javascript">
    $(document).ready(function() {
        var firstTh = $(".datatable-list thead th:first");
        firstTh.removeClass("sorting_asc");
        var table = $(".datatable-list").DataTable({
            autoWidth: false,
            responsive: true,
            processing: false,
            serverSide: true,
            searching: true,
            ordering: true,
            stateSave: true,
            dom: "Bfrtip",
            layout: {
                top2Start: "buttons",
                top2End: {
                    search: {
                        placeholder: ""
                    }
                },
                topStart: "",
                topEnd: "",
                bottomStart: "",
                bottomEnd: "",
                bottom2Start: "info",
                bottom2End: "paging"
            },
            ajax: {
                url: "{{ admin_url('administration/role/list') }}",
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content")
                },
                data: function(d) {
                    d.user_role = $("#user_role").val();
                    d.start_date = $("#start_date").val();
                    d.end_date = $("#end_date").val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'role_id',
                    name: 'role_id'
                },
                {
                    data: 'role_name',
                    name: 'role_name'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                },
            ],
            language: {
                paginate: {
                    first: "<i title='{{ __('common.first') }}' class='fa fa-angle-double-left'></i>",
                    last: "<i title='{{ __('common.last') }}' class='fa fa-angle-double-right'></i>",
                    next: "<i title='{{ __('common.next') }}' class='fa fa-angle-right'></i>",
                    previous: "<i title='{{ __('common.previous') }}' class='fa fa-angle-left'></i>"
                },
                info: "{{ __('common.dt_info') }}",
                infoEmpty: "{{ __('common.dt_infoEmpty') }}",
                infoFiltered: "{{ __('common.dt_infoFiltered') }}"
            },
            aLengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            buttons: [{
                    extend: "collection",
                    text: "{{ __('common.export') }}",
                    buttons: [{
                            extend: "pdf",
                            text: "{{ __('common.pdf') }}",
                            action: function() {
                                window.location.href =
                                    "{{ admin_url('administration/role/export/pdf') }}" +
                                    "?search=" + $("#datatable-list_filter input").val() +
                                    "&user_role=" + $("#user_role").val() +
                                    "&start_date=" + $("#start_date").val() +
                                    "&end_date=" + $("#end_date").val();
                            }
                        },
                        {
                            extend: "excel",
                            text: "{{ __('common.excel') }}",
                            action: function() {
                                window.location.href =
                                    "{{ admin_url('administration/role/export/excel') }}" +
                                    "?search=" + $("#datatable-list_filter input").val() +
                                    "&user_role=" + $("#user_role").val() +
                                    "&start_date=" + $("#start_date").val() +
                                    "&end_date=" + $("#end_date").val();
                            }
                        }
                    ]
                },
                {
                    extend: "pageLength",
                    text: "{{ __('common.show') }} 10 {{ __('common.records') }}"
                }
            ]
        });
        table.on("length.dt", function(e, settings, len) {
            $(".buttons-page-length span").text(
                "{{ __('common.show') }} " + len + " {{ __('common.records') }}"
            );
        });
        $(document).on("click", "#searchform", function() {
            table.draw();
        });
        $(document).on("click", "#resetform", function() {
            $("#formsearch .single-select").val("").trigger("change");
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $(document).on('click', '.statusChange', function() {
            var id = $(this).data('id');
            var types = $(this).data('type');
            if (types == 1) {
                var title = '{{ __('administration.role_inactive_msg') }}';
                var text = '{{ __('administration.inactivate_btn') }}';
                var btncolor = '#dc3545'
            } else {
                var title = '{{ __('administration.role_active_msg') }}';
                var text = '{{ __('administration.activate_btn') }}';
                var btncolor = '#7ddc35'
            }
            Swal.fire({
                title: title,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: "{{ admin_url('administration/role/status') }}",
                        type: 'post',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                .attr('content')
                        },
                        data: {
                            id: id,
                            types: types
                        },
                        success: function(response) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener(
                                        'mouseenter',
                                        Swal.stopTimer)
                                    toast.addEventListener(
                                        'mouseleave',
                                        Swal.resumeTimer
                                    )
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            table.draw();
                        },
                        error: function(data) {
                            $.notify(data.responseJSON.msg, "error");
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('{{ __('common.something_went_wrong_short') }}', '', 'info');
                }
            })
        });
    });
</script>
@endpush