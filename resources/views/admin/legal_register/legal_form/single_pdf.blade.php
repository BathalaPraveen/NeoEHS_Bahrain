@extends('admin.layouts.pdf-layout')

@section('pdf')
    <div style="width:100%;">

        <h3 class="container-bg">{{ getActname($legalregister->legal_register_act_id) }}</h3>

        <table class="view-border w-100 gray-shade" style="border-collapse: collapse; width: 100%; border: 1px solid #000;">
            <thead>
                <tr style="background-color: #f2f2f2; text-align: center;">
                    <th style="border: 1px solid #000; padding: 5px; width: 5%;">Legal Auto Id</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 5%;">PART</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 15%;">SECTION/REGULATION</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 35%;">SUMMARY ITEM</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 35%;">Business Unit</th>
                    @php
                        $buName = getBusinessname($legalregister->main_bu_id);
                    @endphp

                    @if ($buName === 'Rapid Rail')
                        <th style="border: 1px solid #000; padding: 5px; width: 35%;">Line</th>
                    @elseif ($buName !== 'PMB')
                        <th style="border: 1px solid #000; padding: 5px; width: 35%;">Location</th>
                    @endif

                    <th style="border: 1px solid #000; padding: 5px; width: 10%;">APPLICATION</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 10%;">COMPLIANCE<br>(YES/NO/NA)</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 15%;">DOCUMENTS/<br>RECORDS</th>
                    <th style="border: 1px solid #000; padding: 5px; width: 10%;">REMARK</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                        {{ $legalregister->act_form_auto_id }}</td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">{{ $legalregister->part }}</td>
                    <td style="border: 1px solid #000; padding: 5px;">{{ $legalregister->section }}</td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                        {{ $legalregister->summery_item }}</td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                        {{ getBusinessname($legalregister->main_bu_id) }}
                    </td>

                    @php
                        $buName = getBusinessname($legalregister->main_bu_id);
                    @endphp

                    @if ($buName === 'Rapid Rail')
                        <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                            {{ getLineNamebyId($legalregister->main_line_id) }}
                        </td>
                    @elseif ($buName !== 'PMB')
                        <td style="border: 1px solid #000; padding: 5px; text-align: justify;">
                            {{ getLocationName($legalregister->main_location_id) }}
                        </td>
                    @endif

                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                        {{ getApplicationName($legalregister->department) }}</td>
                    <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                        {{ DisplayCompliance($legalregister->compliances) }}</td>
                    <td style="border: 1px solid #000; padding: 5px;">
                        @foreach ($legalregisterUploads as $upload)
                            <div style="margin-bottom: 5px;">
                                <a href="{{ asset('storage/uploads/legal_register/' . $upload->file_name) }}"
                                    target="_blank">
                                    {{ $upload->file_original_name }}
                                </a>
                            </div>
                        @endforeach
                    </td>
                    <td style="border: 1px solid #000; padding: 5px;">{{ $legalregister->remarks }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
