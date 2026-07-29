@extends('admin.layouts.pdf-layout')
@section('title', __('carbon.scope1_emission_intensity_report'))
@section('styles')
    <style>
        body {
            font-family: 'Calibri', 'Gill Sans', 'Trebuchet MS', sans-serif;
            font-size: 12px;
            color: #1a1a2e;
        }
    </style>
@endsection
@section('pdf')
    {{-- Section Banner --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:12px;">
        <tr>
            <td style="background-color:#1845A9; color:#ffffff; padding:10px 14px; font-size:16px; font-weight:bold;">
                {{ __('carbon.scope1_emission_intensity_report') }}
            </td>
        </tr>
    </table>
    {{-- Filters --}}
    @if ($filters['is_exist'])
        <div style="margin-bottom:14px;">
            <p style="margin:3px 0; font-size:12px; color:#333; font-weight:bold;">{{ __('common.filter_by') }}:</p>
            @if (!empty($filters['country']))
                <p style="margin:3px 0; font-size:12px; color:#333;">{{ __('carbon.country') }} : {{ $filters['country'] }}
                </p>
            @endif
            @if (!empty($filters['location']))
                <p style="margin:3px 0; font-size:12px; color:#333;">{{ __('carbon.location') }} : {{ $filters['location'] }}
                </p>
            @endif
            @if (!empty($filters['fromdate']))
                <p style="margin:3px 0; font-size:12px; color:#333;">{{ __('common.start_date') }} :
                    {{ $filters['fromdate'] }}</p>
            @endif
            @if (!empty($filters['enddate']))
                <p style="margin:3px 0; font-size:12px; color:#333;">{{ __('common.end_date') }} : {{ $filters['enddate'] }}
                </p>
            @endif
        </div>
    @endif
    @php
        $totalEmission = $reportData['net_emission'] ?? 0;
        $totalProduction = $reportData['total_production'] ?? 0;
        $intensity = $reportData['intensity'] ?? 0;
    @endphp
    {{-- Report Table --}}
    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:12px;">
        <thead>
            <tr>
                <th
                    style="width:70%; background-color:#1845A9; color:#ffffff; padding:10px 12px; font-weight:bold; font-size:12px; border:1px solid #0f2d78; text-align:center;">
                    {{ __('common.data') }}
                </th>
                <th
                    style="background-color:#1845A9; color:#ffffff; padding:10px 12px; font-weight:bold; font-size:12px; border:1px solid #0f2d78; text-align:center;">
                    {{ __('carbon.fy') }} {{ $year }} &ndash; {{ $year + 1 }}
                </th>
            </tr>
        </thead>
        <tbody>
            {{-- Row 1 --}}
            <tr>
                <td
                    style="text-align:center; background-color:#ffffff; color:#1a1a2e; padding:9px 12px; border:1px solid #c5cde8;">
                    {{ __('carbon.net_emission') }} (t CO&#x2082;e)
                </td>
                <td
                    style="text-align:center; background-color:#ffffff; color:#1a1a2e; padding:9px 12px; border:1px solid #c5cde8;">
                    {{ number_format($totalEmission, 0) }}
                </td>
            </tr>
            {{-- Row 2 --}}
            <tr>
                <td
                    style="text-align:center; background-color:#ffffff; color:#1a1a2e; padding:9px 12px; border:1px solid #c5cde8;">
                    {{ __('carbon.total_production_units') }}
                </td>
                <td
                    style="text-align:center; background-color:#ffffff; color:#1a1a2e; padding:9px 12px; border:1px solid #c5cde8;">
                    {{ number_format($totalProduction, 0) }}
                </td>
            </tr>
            {{-- Row 3 --}}
            <tr>
                <td
                    style="text-align:center; background-color:#ffffff; color:#1a1a2e; padding:9px 12px; border:1px solid #c5cde8;">
                    {{ __('carbon.emission_intensity') }} (t CO&#x2082;e / unit)
                </td>
                <td
                    style="text-align:center; background-color:#ffffff; color:#1a1a2e; padding:9px 12px; border:1px solid #c5cde8;">
                    {{ number_format($intensity, 2) }}
                </td>
            </tr>
        </tbody>
    </table>
@endsection
