@extends('admin.layouts.pdf-layout')
@section('title', __('carbon.lca_pdf'))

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
            <td class="gray">{{ __('carbon.revision_no') }}: {{ $LcaReportData->revision }}</td>
            <td class="gray" style="text-align:left;">
                {{ __('carbon.year') }} : {{ getFinancialYear($LcaReportData->year) }}
            </td>
        </tr>
    </table>

    <!-- MAIN TABLE -->
    <table class="table-border">
        <tr>
            <td class="gray" style="width:25%;">{{ __('carbon.product_name') }}:</td>
            <td colspan="3">{{ getLCAProductname($LcaReportData->product) }}</td>
        </tr>

        <tr>
            <td colspan="4" class="green-header">
                {{ __('carbon.product_environmental_indicators') }}
            </td>
        </tr>

        <tr>
            <td class="light-green" style="width:35%;">
                {{ __('carbon.product_carbon_footprint') }}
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
                {{ __('carbon.cfp_note') }}
            </td>
        </tr>
    </table>

    <!-- BOXES -->
    <table class="box-table">
        <tr>
            <td class="box" style="width:48%;">
                <div class="box-title">{{ __('carbon.approach_adopted') }}:</div>
                <p>
                    {{ __('carbon.approach_description') }}
                </p>
            </td>

            <td style="width:4%;"></td>

            <td class="box" style="width:48%;">
                <div class="box-title">{{ __('carbon.standards_methods') }}:</div>
                <p>
                    {{ __('carbon.standards_description') }}
                </p>
            </td>
        </tr>
    </table>

    <!-- DISCLAIMER -->
    <div class="disclaimer">
        <div class="disclaimer-title">{{ __('carbon.disclaimer') }}:</div>
        {{ __('carbon.disclaimer_text') }}
    </div>

</div>

@stop