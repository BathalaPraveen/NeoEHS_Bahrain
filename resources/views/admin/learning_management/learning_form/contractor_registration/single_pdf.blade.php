@extends('admin.layouts.pdf-layout')

@section('pdf')
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;" border="1" cellpadding="8">
        <thead>
            <tr>
                <th colspan="2" style="text-align: left; background-color: #4a5fc1; color: white; font-size: 18px;">
                    Contractor Registered Company
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="text-align: left; width: 30%; background-color: #f2f2f2;">SSM Number</th>
                <td>{!! $contractorRegistration->ssm_number !!}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Company Name</th>
                <td>{{ $contractorRegistration->company_name }}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">PIC First Name</th>
                <td>{{ $contractorRegistration->pic_first_name }}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">PIC Last Name</th>
                <td>{{ $contractorRegistration->pic_last_name }}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Email ID</th>
                <td>{{ $contractorRegistration->email_id }}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Phone Number</th>
                <td>{{ $contractorRegistration->phone_number }}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">Attachment</th>
                <td>
                    @if (!empty($contractorRegistrationDocumentUploads->file_path))
                        <a href="{{ asset('storage/' . $contractorRegistrationDocumentUploads->file_path) }}" target="_blank">
                            {{ $contractorRegistrationDocumentUploads->file_original_name }}
                        </a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">{{ __('common.created_by') }}</th>
                <td>{{ getusername($contractorRegistration->created_by) }}</td>
            </tr>
            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">{{ __('common.created_date') }}</th>
                <td>{{ displayDateformat($contractorRegistration->created_at) }}</td>
            </tr>

            @if ($contractorRegistration->updated_by)
                <tr>
                    <th style="text-align: left; background-color: #f2f2f2;">Updated By</th>
                    <td>{{ getusername($contractorRegistration->updated_by) }}</td>
                </tr>
                <tr>
                    <th style="text-align: left; background-color: #f2f2f2;">Updated At</th>
                    <td>{{ displayDateformat($contractorRegistration->updated_at) }}</td>
                </tr>
            @endif

            <tr>
                <th style="text-align: left; background-color: #f2f2f2;">{{ __('common.status') }}</th>
                <td>{!! getActiveStatus($contractorRegistration->status) !!}</td>
            </tr>
        </tbody>
    </table>
@endsection
