@extends('admin.layouts.pdf-layout')
@section('title', 'Legal CAR PDF')


@section('pdf')

    <div style="width:100%;">
        <table class="table" style="width:100%;border: 0.5px solid;">
            <thead>
                <tr style="background-color: #f2f2f2;">


                    @foreach ($header as $key => $value)
                        <td style='padding: 7px;border: 0.5px solid;font-weight:bold;text-align:center;'>
                            {{ $value }}
                        </td>
                    @endforeach
                </tr>
            </thead>

            <tbody>

                @php
                    $i = 1;
                @endphp

                @foreach ($content as $key => $value)
                    <tr>
                        <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                            {{ $i }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->auto_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->legal_form_auto_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getActname($value->legal_act_name_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getBusinessname($value->bu_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getusername($value->act_issued_by) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->act_issue_date) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->legal_targeted_date) }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {!! DisplayLegalCARStatus($value->legal_car_status) !!}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getusername($value->created_by) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->created_at) }}
                        </td>

                    </tr>
                    @php
                        $i++;
                    @endphp
                @endforeach
            </tbody>
        </table>
        <br>
    </div>
@endsection
