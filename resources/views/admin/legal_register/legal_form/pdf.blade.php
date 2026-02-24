@extends('admin.layouts.pdf-layout')
@section('title', 'Legal Form PDF')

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
                            {{ ($value->act_form_auto_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getActname($value->legal_register_act_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getBusinessUnit($value->main_bu_id) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->part }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->section }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ DisplayCompliance($value->compliances) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getusername($value->created_by) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ Displaydateformat($value->created_at) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {!! DisplayLegalregisterStatus($value->legal_status) !!}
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
