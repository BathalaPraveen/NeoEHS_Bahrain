@extends('admin.layouts.layout')
@section('title', __('safety_inspection_management.view_inspection'))
@section('pageurl', admin_url('monthly_inspection/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
@endpush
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
                            <li class="breadcrumb-item">{{ __('safety_inspection_management.inspection_management') }}</li>
                            <li class="breadcrumb-item active"><a href="{{ admin_url('monthly_inspection/list') }}">{{ __('safety_inspection_management.inspection_list') }}</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_inspection_management.view_inspection') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('safety_inspection_management.view_inspection') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('monthly_inspection/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>{{ __('safety_inspection_management.basic_details') }}</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.inspection_id_label') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $inspectionData->ins_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reporter_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($inspectionData->ins_reporter_id) }}
                                                                    <input type="hidden" id="supperviser_reporter_id"
                                                                        name="supperviser_reporter_id"
                                                                        value="{{ $inspectionData->ins_reporter_id }}">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reporters_designation') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($inspectionData->ins_reporter_desg_id) }}
                                                                    <input type="hidden" id="fk_obs_supervisor_des_id"
                                                                        name="fk_obs_supervisor_des_id"
                                                                        value="{{ $inspectionData->ins_reporter_desg_id }}">
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.reported_date_time') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($inspectionData->ins_report_datetime) }}
                                                                </td>
                                                            </tr>

                                                            <tr>

                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname(isset($inspectionData->ins_comp_id) ? $inspectionData->ins_comp_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname(isset($inspectionData->ins_area_id) ? $inspectionData->ins_area_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname(isset($inspectionData->ins_building_id) ? $inspectionData->ins_building_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment(isset($inspectionData->ins_dept_id) ? $inspectionData->ins_dept_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.project') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getProjectname(isset($inspectionData->ins_project_id) ? $inspectionData->ins_project_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.category') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $inspcat }}
                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <td style="width: 20%; text-align: left;"><b>{{ __('safety_inspection_management.date_of_inspection') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;" colspan="4">
                                                                    {{ Displaydateformat($inspectionData->ins_date) }}
                                                                </td>
                                                            </tr>


                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table">
                                                            <thead
                                                                class="container-bg">
                                                                <tr>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">{{ __('safety_inspection_management.s_no') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('safety_inspection_management.items_to_be_checked') }}
                                                                    </th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">{{ __('safety_inspection_management.outcome') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">{{ __('safety_inspection_management.description') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="subcategory_table"
                                                                style="border: 1px solid lightgray;">
                                                                <?php if (!empty($subcategorydata)): ?>
                                                                <?php
                                                                                            $groupedItems = [];
                                                                                            $slno = 1;
                                                                                            $description = [];
                                                                                            foreach ($subcategorydata as $item) {
                                                                                                $groupedItems[$item->subcategory][] = $item;
                                                                                            }
                                                                                            foreach ($groupedItems as $subcategory => $items): ?>

                                                                <tr class="bg-light font-weight-bold">
                                                                    <td colspan="4" style="text-align:left;"
                                                                        class="text-left p-3"
                                                                        style="border: 1px solid lightgray; font-size:12px">
                                                                        <?= htmlspecialchars($subcategory) ?>
                                                                    </td>
                                                                </tr>

                                                                <?php foreach ($items as $key => $item):
                                                                                                    $desc = '-';
                                                                                                    $outcome = '0' ?>

                                                                <?php if (!empty($itemData)) {
                                                                                                        foreach ($itemData as $key => $itemvalue):

                                                                                                            if ($itemvalue->fk_item_subcatdata_id == $item->id) {

                                                                                                                $desc = $itemvalue->insp_desc;
                                                                                                                $outcome = $itemvalue->insp_item_condition;
                                                                                                            } ?>

                                                                <?php endforeach;
                                                                                                    } ?>


                                                                <tr class="border-top border-secondary"
                                                                    style="border: 1px solid lightgray;">
                                                                    <?php
                                                                    $currentSlno = $slno++;
                                                                    $description[$item->id] = $desc;
                                                                    $serialNumbers[$item->id] = $currentSlno;
                                                                    ?>
                                                                    <td class="text-left align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $currentSlno ?>
                                                                    </td>
                                                                    <td class="text-left align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $item->subcategorydata ?>
                                                                    </td>
                                                                    <td class="text-center align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $monthly_status[$outcome] ?>
                                                                    </td>
                                                                    <td class="text-left align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?= $desc ?>
                                                                    </td>
                                                                </tr>

                                                                <?php endforeach; ?>
                                                                <?php endforeach; ?>
                                                                <?php else: ?>
                                                                <tr>
                                                                    <td colspan="4"
                                                                        style="text-align: center; border: 1px solid lightgray;">
                                                                        {{ __('safety_inspection_management.no_data_available') }}
                                                                    </td>
                                                                </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if (!empty($evidenceData) && count($evidenceData) > 0)
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>{{ __('safety_inspection_management.evidence_attachments') }}</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('safety_inspection_management.s_no') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">{{ __('safety_inspection_management.evidence_images') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">{{ __('safety_inspection_management.description') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="subcategory_table"
                                                                style="border: 1px solid lightgray;">
                                                                <?php
                                                                                            $groupedEvidence = [];
                                                                                            foreach ($evidenceData as $image) {
                                                                                                $groupedEvidence[$image->fk_img_subcatdata_id][] = $image;
                                                                                            }

                                                                                            foreach ($groupedEvidence as $fk_subcatdata_id => $images) {
                                                                                                $sno = $serialNumbers[$fk_subcatdata_id] ?? '';
                                                                                                $descriptions = $description[$fk_subcatdata_id] ?? '';
                                                                                            ?>
                                                                <tr>
                                                                    <td class="text-center align-middle"
                                                                        style="border: 1px solid lightgray; font-size:12px">
                                                                        <?php echo $sno; ?>
                                                                    </td>
                                                                    <td class="text-center align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?php foreach ($images as $image) { ?>
                                                                        <img src="<?php echo admin_url($image->insp_file_path); ?>"
                                                                            alt="Evidence Image"
                                                                            style="width: 3cm; height: 2cm; margin-right: 5px;">
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td class="align-middle"
                                                                        style="border: 1px solid lightgray;">
                                                                        <?php echo $descriptions; ?>
                                                                    </td>
                                                                </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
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
    <script type="text/javascript"></script>
@endpush
