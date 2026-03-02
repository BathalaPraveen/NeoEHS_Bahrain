@extends('admin.layouts.pdf-layout')
@section('title', 'Inspection Report PDF')
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }

    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }

    .evidence-img {
        width: 100px;
        height: 80px;
    }

    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }

    .value-cell {
        width: 25%;
        text-align: left;
    }

    .full-value-cell {
        width: 75%;
        text-align: left;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }

    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }

    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }

    .status-approved {
        color: green;
        font-weight: bold;
    }

    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>
@section('pdf')
    <div style="width:100%;">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ $inspectionData->ins_id ?? '' }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">Basic Details</td>
            </tr>

            <tr>
                <td class="label-cell">Inspection ID</td>
                <td class="value-cell">
                    {{ $inspectionData->ins_id }}
                </td>

                <td class="label-cell">Reporter Name</td>
                <td class="value-cell">
                    {{ getUsername($inspectionData->ins_reporter_id) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell">
                    {{ getDesignationname($inspectionData->ins_reporter_desg_id) }}
                </td>

                <td class="label-cell">Reported Date and Time</td>
                <td class="value-cell">
                    {{ Displaydatetimeformat($inspectionData->ins_report_datetime) }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">Company</td>
                <td class="value-cell">
                    {{ getCompanyname($inspectionData->ins_comp_id ?? '-') }}
                </td>

                <td class="label-cell">Location Name</td>
                <td class="value-cell">
                    {{ getLocationname($inspectionData->ins_area_id ?? '-') }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">Unit Name</td>
                <td class="value-cell">
                    {{ getUnitname($inspectionData->ins_building_id ?? '-') }}
                </td>

                <td class="label-cell">Department Name</td>
                <td class="value-cell">
                    {{ getDepartment($inspectionData->ins_dept_id ?? '-') }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">Project</td>
                <td class="value-cell">
                    {{ getProjectname($inspectionData->ins_project_id ?? '-') }}
                </td>

                <td class="label-cell">Category</td>
                <td class="value-cell">
                    {{ $inspcat ?? '-' }}
                </td>
            </tr>

            <tr>
                <td class="label-cell">Date of Inspection</td>
                <td class="value-cell" colspan="3">
                    {{ Displaydateformat($inspectionData->ins_date) }}
                </td>
            </tr>
        </table>

        <table class="info-table">
    <tr>
        <td colspan="4" class="section-header">Inspection Checklist</td>
    </tr>

    <tr class="table-head">
        <th>S.No</th>
        <th>Items to be checked</th>
        <th>Outcome</th>
        <th>Description</th>
    </tr>

    <?php if (!empty($subcategorydata)): ?>

        <?php
            $groupedItems = [];
            $slno = 1;
            $description = [];

            foreach ($subcategorydata as $item) {
                $groupedItems[$item->subcategory][] = $item;
            }
            foreach ($groupedItems as $subcategory => $items):
        ?>

        <tr>
            <td colspan="4" class="subcategory-row">
                <?= htmlspecialchars($subcategory); ?>
            </td>
        </tr>

        <?php foreach ($items as $key => $item):
            $desc = '-';
            $outcome = '0';
        ?>

            <?php if (!empty($itemData)) {
                foreach ($itemData as $key => $itemvalue):
                    if ($itemvalue->fk_item_subcatdata_id == $item->id) {
                        $desc = $itemvalue->insp_desc;
                        $outcome = $itemvalue->insp_item_condition;
                    }
                endforeach;
            } ?>

            <?php
                $currentSlno = $slno++;
                $description[$item->id] = $desc;
                $serialNumbers[$item->id] = $currentSlno;
            ?>

            <tr>
                <td class="center"><?= $currentSlno ?></td>
                <td><?= $item->subcategorydata; ?></td>
                <td class="center"><?= $monthly_status[$outcome]; ?></td>
                <td><?= $desc; ?></td>
            </tr>

        <?php endforeach; ?>
        <?php endforeach; ?>

    <?php else: ?>
        <tr>
            <td colspan="4" class="center">No data available</td>
        </tr>
    <?php endif; ?>
</table>

<table class="info-table">
    <tr>
        <td colspan="3" class="section-header">Evidence Details</td>
    </tr>

    <tr class="table-head">
        <th>Item No.</th>
        <th>Evidence Images</th>
        <th>Description</th>
    </tr>

    <?php if (!empty($evidenceData)): ?>

        <?php
            $groupedEvidence = [];
            foreach ($evidenceData as $image) {
                $groupedEvidence[$image->fk_img_subcatdata_id][] = $image;
            }

            foreach ($groupedEvidence as $fk_subcatdata_id => $images):
                $sno = isset($serialNumbers[$fk_subcatdata_id]) ? $serialNumbers[$fk_subcatdata_id] : '-';
                $descriptions = isset($description[$fk_subcatdata_id]) ? $description[$fk_subcatdata_id] : '-';
        ?>

        <tr>
            <td class="center">
                <?php echo $sno; ?>
            </td>

            <td style="padding:10px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <?php
                            $imgCount = 0;
                            foreach ($images as $image):
                                $imgCount++;
                        ?>
                            <td style="width:33%; padding:5px; text-align:center;">
                                <img
                                    src="<?php echo public_path($image->insp_file_path); ?>"
                                    style="width:100px; height:80px; object-fit:cover; border:1px solid #ccc;">
                            </td>

                            <?php if ($imgCount % 3 == 0): ?>
                                </tr><tr>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    </tr>
                </table>
            </td>

            <td>
                <?php echo $descriptions; ?>
            </td>
        </tr>

        <?php endforeach; ?>

    <?php else: ?>
        <tr>
            <td colspan="3" class="center">No data available</td>
        </tr>
    <?php endif; ?>
</table>



    </div>
@endsection
