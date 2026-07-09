@extends('admin.layouts.pdf-layout')
@section('title', __('administration.contractor_management_pdf'))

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
                            {{ $value->cont_id }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->cont_name }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getCompanyname($value->cont_company) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getLocationname($value->cont_location)}}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getUnitname($value->cont_unit) }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getDepartment($value->cont_dept) }}
                        </td>
                         <td style="padding:7px; border:0.5px solid;">
                            @php
                                $status = $value->status == 1 ? __('common.pending') :
                                        ($value->status == 2 ? __('common.active') :
                                        ($value->status == 3 ? __('common.deactive') : __('common.unknown')));
                            @endphp
                            {{ $status }}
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