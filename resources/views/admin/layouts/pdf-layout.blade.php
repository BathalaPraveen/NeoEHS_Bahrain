@php
$logoPath = app()->getLocale() == 'ar'
? public_path('assets/admin/images/brand-logos/logo-rtl.png')
: public_path('assets/pdf-images/logo-img.png');

$logo = '<img src="' . $logoPath . '" style="width:20%;">';
@endphp


<html>

<head>
    <style>
        @page {
            size: auto;
            /* margin-header: 0mm; */
            /* margin-footer: 3mm; */
            odd-header-name: html_myHeader1;
            even-header-name: html_myHeader2;
            odd-footer-name: html_myFooter1;
            even-footer-name: html_myFooter2;
        }

        @page noheader {
            odd-header-name: _blank;
            even-header-name: _blank;
            odd-footer-name: _blank;
            even-footer-name: _blank;
        }


        .table {
            width: 100%;
        }

        body {

            font-size: 13px;
            font-family: 'Calibri', 'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif
        }

        table {
            width: 100%;
        }

        .container-bg {
            background-color: rgb(24, 69, 169);
            padding: 10px;
            color: white !important;
            margin: 0px 0px 5px 0px;
            font-size: 18px;
        }

        .section-header {
            background-color: #221F20;
            color: white;
            text-align: center;
            padding: 8px 0;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .view-border {
            border: 1px solid #9a9a9a1d !important;
        }

        .view-border td,
        th {
            border: 1px solid #9a9a9a1d !important;
        }

        .view-border-black {
            border: 1px solid #000 !important;
        }

        .view-border-black td,
        th {
            border: 1px solid #000 !important;
        }

        .pdf-header {
            width: 80%;
            padding: 10px;
            font-size: 18px;
            background: rgb(24, 69, 169);
            color: #ffffff;
        }

        .table-odd-color {
            background-color: #e4e4e43e;
        }

        .text-bold {
            font-weight: bold;
        }

        .bg-gray {
            background-color: #d2d2d245
        }

        .bg-gray-2 {
            background-color: #a7a5a56a
        }

        .bg-gray-3 {
            background-color: #7978786a
        }

        .dark-bg {
            background-color: #000;
        }

        .italic {
            font-style: italic;
        }

        .w-100 {
            width: 100%;
        }

        .w-50 {
            width: 50%;
        }

        .w-25 {
            width: 25%;
        }

        .w-30 {
            width: 30%;
        }

        .w-12 {
            width: 12%;
        }

        .w-70 {
            width: 70%;
        }

        .gray-shade th {
            background-color: #d2d2d245
        }

        .flex-center {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-center {
            justify-content: center;
        }

        .align-items-center {
            align-items: center;
        }

        .bg-white {
            background-color: #ffffff;
        }

        .double-underline {
            text-decoration: underline;
            text-decoration-style: double;
            color: #000
        }

        .mb-2 {
            margin-bottom: 20px;
        }

        .pb-0 {
            padding-bottom: -10px;
        }

        .pt-0 {
            padding-top: -10px;
        }

        .p-5 {
            padding: 5px;
        }

        .h-20 {
            height: 20px;
        }

        .h-30 {
            height: 30px;
        }
    </style>

    <title>@yield('title') | {{ env('APP_NAME') }}</title>

</head>

<body>
    @php
    $isRtl = app()->getLocale() == 'ar';
    @endphp

    <htmlpageheader name="myHeader1" style="display:block;">
        <table border="0" style="width:100%;border:0;border-bottom: 4px solid #000;background-color: #FFF;">
            <tr>
                <td border="0" style="width:50%;float:left;text-align:left;">
                    {!! $isRtl ? $pagetitle : $logo !!}
                </td>
                <td border="0"
                    style="width:50%;float:right;text-align:right;font-size: 24px;font-weight:bold;font-family: Georgia, serif;">
                    {!! $isRtl ? $logo : $pagetitle !!}
                </td>
            </tr>
        </table>
    </htmlpageheader>

    <htmlpagefooter name="myFooter1" style="display:none">
        <table width="100%"
            style="width:100%;border:0;background-color: #FFF;border-top: 4px solid #000;padding-top:10px;padding-bottom:10px;">
            <tr>
                <td width="33%">
                    <span style="font-style: italic;" dir="ltr">
                        {{ $isRtl ? __('common.page') . ' {PAGENO}/{nbpg}' : '{DATE d-m-Y}' }}
                    </span>
                </td>
                <td width="33%" align="center" style="font-weight: bold; font-style: italic;">

                </td>
                <td width="33%" style="text-align: right;">
                    <span dir="ltr">
                        {{ $isRtl ? '{DATE Y-m-d}' : __('common.page') . ' {PAGENO}/{nbpg}' }}
                    </span>
                </td>
            </tr>
        </table>
    </htmlpagefooter>


    @yield('pdf')
</body>

</html>
