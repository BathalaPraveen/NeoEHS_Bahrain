@extends('admin.layouts.pdf-layout')
@section('title', 'Safety Briefing Material PDF')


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
                            {{ $value->safety_brefing_material_auto_id }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ $value->safety_brefing_material }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getBusinessname($value->bu_id) }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getLearningManagementType($value->safety_brief_type_id) }}
                        </td>

                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getLocationName($value->location_id) }}
                        </td>


                        <td style='padding: 7px;border: 0.5px solid'>
                            @php
                                $status = $value->status == 1 ? 'Active' : 'In-Active';
                            @endphp
                            {{ $status }}
                        </td>
                        <td style='padding: 7px;border: 0.5px solid'>
                            {{ getUsername($value->created_by) }}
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
