@extends('admin.layouts.pdf-layout')
@section('title', 'LCA PDF')

<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
    }

    .subtitle {
        text-align: center;
        color: #2e7d32;
        font-size: 22px;
        font-weight: bold;
        border: 1px solid #999;
        padding: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    /* ✅ APPLY BORDER ONLY WHERE NEEDED */
    .table-border td {
        border: 1px solid #000;
        padding: 6px;
    }

    .gray {
        background: #e0e0e0;
        font-weight: bold;
    }

    p {
        font-size: 12px;
        margin: 0;
    }

    .green-header {
        background: #2e7d32;
        color: #fff;
        text-align: left;
        font-weight: bold;
    }

    .light-green {
        background: #c5e1a5;
        font-weight: bold;
    }

    .note {
        background: #c5e1a5;
        font-size: 11px;
    }

    /* BOXES */
    .box-table {
        width: 100%;
        margin-top: 10px;
    }

    .box {
        border: 2px solid #000;
        background: #dce775;
        padding: 10px;
        vertical-align: top;
    }

    .box-title {
        color: red;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .disclaimer {
        margin-top: 10px;
        font-size: 10px;
    }

    .disclaimer-title {
        color: red;
        font-weight: bold;
        font-size: 15px;
    }
</style>

@section('pdf')

<div>

    <!-- TITLE -->
    <div class="subtitle">
        {{ getLCAProductname($LcaReportData->product) }}
    </div>

    <!-- HEADER -->
    <table class="table-border">
        <tr>
            <td class="gray">Revision No: {{ $LcaReportData->revision }}</td>
            <td class="gray" style="text-align:left;">
                Year : {{ getFinancialYear($LcaReportData->year) }}
            </td>
        </tr>
    </table>

    <!-- MAIN TABLE -->
    <table class="table-border">
        <tr>
            <td class="gray" style="width:25%;">Product Name:</td>
            <td colspan="3">{{ getLCAProductname($LcaReportData->product) }}</td>
        </tr>

        <tr>
            <td colspan="4" class="green-header">
                Product Environmental Indicators
            </td>
        </tr>

        <tr>
            <td class="light-green" style="width:35%;">
                Product Carbon Footprint
            </td>

            <td class="light-green" style="text-align:center; width:25%;">
                {{ $LcaReportData->footprint ?? '-' }}
            </td>

            <td class="light-green" style="text-align:center; width:25%;">
                [ {{ getLCAUomname($LcaReportData->uom ?? '-') }} ]
            </td>

            <td class="light-green" style="text-align:center; width:15%;">
                ISO 14067
            </td>
        </tr>

        <tr>
            <td colspan="4" class="note">
                The Carbon Footprint of the Product (CFP) has been calculated following the principles of ISO 14067
            </td>
        </tr>
    </table>

    <!-- BOXES -->
    <table class="box-table">
        <tr>
            <td class="box" style="width:48%;">
                <div class="box-title">Approach Adopted:</div>
                <p>
                    NeoEhs adopts approach "Gate to Gate" means all emissions from Raw material extraction to Product manufacturing is considered.
                </p>
            </td>

            <td style="width:4%;"></td>

            <td class="box" style="width:48%;">
                <div class="box-title">Standards & Methods:</div>
                <p>
                    Calculation is formulated by external Life Cycle Assessment (LCA) experts following the principles of ISO 14040 (LCA) & ISO 14067
                </p>
            </td>
        </tr>
    </table>

    <!-- DISCLAIMER -->
    <div class="disclaimer">
        <div class="disclaimer-title">Disclaimer:</div>
        The carbon footprint information presented here is based on internal data and analysis. The data is dependent on data from various stakeholders in the value chain. We are constantly working to improve the quality of the data. Please note that this information is provided as a reference for the product and without guarantee or warranty. We are not liable for any deviations from the data presented.
    </div>

</div>

@stop
