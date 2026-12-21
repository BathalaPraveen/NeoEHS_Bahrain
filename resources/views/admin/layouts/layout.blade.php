<!DOCTYPE html>
<html lang="{{ $langid ?? 'en' }}" dir="{{ $isRtl ?? false ? 'rtl' : 'ltr' }}" data-nav-layout="vertical"
    data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">
<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="NeoEHS" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> @yield('title')
        {{-- | {{ env('APP_NAME') }} --}}
    </title>
    <link rel="shortcut icon" href="{{ asset('assets/admin/images/brand-logos/favicon1.png') }}">
    <!-- Choices JS -->
    <script src="{{ asset('assets/admin/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <!-- Main Theme Js -->
    <script src="{{ asset('assets/admin/js/main.js') }}"></script>
    <script>
        window.assetBase = "{{ asset('/') }}";
    </script>
    <!-- Bootstrap Css -->
    {{-- <link id="style" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"> --}}
    @if (($currentlanguage?->short_name ?? app()->getLocale()) == 'ar')
        <link id="style" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.rtl.min.css') }}"
            rel="stylesheet">
    @else
        <link id="style" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <!-- Style Css -->
    <link href="{{ asset('assets/admin/css/styles.css') }}" rel="stylesheet">
    <!-- Scrollbar CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/jasny-bootstrap/css/jasny-bootstrap.min.css') }}">


    <!-- Icons Css -->
    <link href="{{ asset('assets/admin/css/icons.css') }}" rel="stylesheet">
    <!-- Node Waves Css -->
    <link href="{{ asset('assets/admin/libs/node-waves/waves.min.css') }}" rel="stylesheet">
    <!-- Simplebar Css -->
    <link href="{{ asset('assets/admin/libs/simplebar/simplebar.min.css') }}" rel="stylesheet">
    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset('assets/admin/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/libs/@simonwep/pickr/themes/nano.min.css') }}">
    <!-- Choices Css -->
    <link rel="stylesheet" href="{{ asset('assets/admin/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <!-- FlatPickr CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/libs/flatpickr/flatpickr.min.css') }}">
    <!-- FlatPickr CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-datepicker/css/datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/lightbox/css/lightbox.min.css') }}">
    <!-- clockpicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/clockpicker/css/bootstrap-clockpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/crop-js/cropper.min.css') }}">
    {{-- Ckeditor --}}
    <script src="{{ asset('assets/plugins/ckeditor/ckeditor.js') }}"></script>
    <style>
        /* .select2 {
            width: 100% !important;
        } */
        .fa {
            /* color: #fff !important; */
            font-size: 20px;
        }

        .fa-filter {
            color: #fff !important;
        }

        .flatpickr-input {
            background: white !important;
            color: black !important;
        }

        .input-group-text i.fa-calendar-alt {
            color: #2196F3 !important;
        }

        .flatpickr-calendar .flatpickr-prev-month,
        .flatpickr-calendar .flatpickr-next-month {
            color: #2196F3 !important;
        }

        /* .card-dashboard-style {
            color: #262b66;
            font-size: 18px;
        } */
        .container-bg {
            background-color: rgb(44 79 130);
            padding: 12px;
            color: white !important;
            margin: 0px 0px 5px 0px;
        }

        .view-border {
            border: 1px solid #80808055 !important;
        }

        .view-border td {
            border: 1px solid #80808055 !important;
        }

        .app-sidebar * {
            white-space: normal !important;
            word-wrap: break-word !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        .aclassremove {
            text-decoration: none !important;
        }

        .form-label {
            font-size: 14px;
        }

        .image-font-size {
            font-size: 13px !important;
        }

        .page-breadcrumb {
            margin-top: 1rem !important;
        }

        .page {
            min-height: 2vh;
        }

        .addmore-different-style {
            border-radius: 5px;
            margin-bottom: 5px;
            box-shadow: 1px 1px 5px #2331854a;
        }

        .require::after {
            content: ' *';
            color: red;
        }

        .clockpicker-popover {
            position: absolute;
        }

        .table {
            --bs-table-bg: transparent;
        }

        .count-label {
            color: #fa9939 !important;
            cursor: pointer !important;
        }

        input[type="text"]:read-only {
            background-color: #f5f5f5;
            color: #333;
            border: 1px solid #ccc;
        }

        /* search-btn */
        .search-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .search-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* add-btn */
        .add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* remove-btn */
        .remove-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .remove-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* overall-btn */
        .overall-report {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .overall-report:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* approve-btn */
        .approve-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .approve-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* reject-btn */
        .reject-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .reject-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* trash btn */
        .reset-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .reset-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* submit btn */
        .submit-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .submit-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }

        /* pending status */
        .pending-status {
            background-color: #ffc107 !important;
        }

        /* approve status */
        .approve-status {
            background-color: #198754 !important;
        }

        /* reject status */
        .reject-status {
            background-color: orange !important;
        }

        /* Left Menu Color */
        .leftmenu-color {
            color: #fff;
            transition: color 0.2s ease;
        }

        .leftmenu-master {
            color: white;
        }

        .leftmenu-master {
            color: white;
            background-color: transparent;
        }

        li.slide:hover>a.leftmenu-master {
            color: black !important;
            background-color: white !important;
            padding: 10px;
            border-radius: 5px;
        }

        li.slide:hover>a.leftmenu-master i {
            color: black !important;
            background-color: transparent !important;
            padding-right: 5px;
        }

        li.slide:hover>a.leftmenu-color,
        li.slides:hover>a.leftmenu-color {
            color: #000 !important;
        }

        tbody,
        td,
        tfoot,
        th,
        thead,
        tr {
            border-color: #93a2b3 !important;
            border-style: solid;
            border-width: 0
        }

        .border {
            border-color: #93a2b3 !important;
        }

        .img-thumbnail {
            border-color: #93a2b3 !important;
        }

        /* FullCalendar month & year title fix */
        .fc .fc-toolbar-title {
            color: #1f3c88 !important;
            /* dark blue */
            font-weight: 700 !important;
            font-size: 20px !important;
            text-transform: capitalize;
        }

        /* Optional: toolbar buttons style */
        .fc .fc-button {
            background-color: #536bf5 !important;
            border-color: #536bf5 !important;
            color: #fff !important;
        }

        .fc .fc-button:hover {
            background-color: #4159d1 !important;
        }

        /* Full page overlay (optional) */
        .loader-overlay {
            position: fixed;
            inset: 0;
            background: #ffffffc3;
            display: grid;
            place-items: center;
            z-index: 999999;
            transition: opacity .25s ease, visibility .25s ease;
        }

        .loader-overlay.hide {
            opacity: 0;
            visibility: hidden;
        }

        /* Circle container */
        .dot-circle {
            --size: 84px;
            /* overall circle size */
            --dot: 12px;
            /* dot size */
            --radius: 32px;
            /* distance from center */
            --duration: 1s;
            /* speed */
            position: relative;
            width: var(--size);
            height: var(--size);
        }

        /* Dots */
        .dot-circle span {
            position: absolute;
            top: 50%;
            left: 50%;
            width: var(--dot);
            height: var(--dot);
            border-radius: 50%;
            background: #1f2f4a;
            /* base color */
            transform:
                translate(-50%, -50%) rotate(calc((var(--i) - 1) * 30deg)) translateY(calc(var(--radius) * -1));
            opacity: 0.15;
            /* key: staggered fade to create spinning trail */
            animation: dotFade var(--duration) linear infinite;
            animation-delay: calc((var(--i) - 1) * (var(--duration) / 12));
        }

        /* Fade cycle */
        @keyframes dotFade {
            0% {
                opacity: 1;
            }

            60% {
                opacity: 0.25;
            }

            100% {
                opacity: 0.15;
            }
        }

        /* Selected child (List Employee) */
        .slides.active>a {
            background: #fff !important;
            color: #000 !important;
            border-radius: 6px;
            padding: 10px;
        }

        /* Inner parents (Employee Management, Master) */
        .slide.has-sub.parent-active:not(.top-parent)>a {
            background: #fff !important;
            color: #000 !important;
            border-radius: 6px;
            padding: 10px;
        }

        /* Top-level parent (Administration) → ONLY label white */
        .slide.has-sub.parent-active.top-parent>a .side-menu__label {
            background: #fff !important;
            color: #000 !important;
            border-radius: 6px;
            padding: 6px 12px;
        }

        /* Prevent hover override */
        .slide.has-sub.parent-active>a:hover,
        .slides.active>a:hover {
            color: #000 !important;
        }

        /* ===== SweetAlert2 Toast Proper Alignment Fix ===== */

        .swal2-popup.swal2-toast {
            display: flex !important;
            align-items: center !important;
            padding: 12px 16px !important;
        }

        .swal2-popup.swal2-toast .swal2-icon {
            margin: 0 12px 0 0 !important;
            align-self: center !important;
        }

        .swal2-popup.swal2-toast .swal2-title {
            margin: 0 !important;
            padding: 0 !important;
            line-height: normal !important;
            display: flex !important;
            align-items: center !important;
        }

        .swal2-popup.swal2-toast .swal2-close {
            margin-left: auto !important;
        }

        /* GLOBAL TABLE SCROLL FIX */
        .table-responsive {
            overflow-x: auto;
            scrollbar-width: thick;
            /* Firefox */
            scrollbar-color: #888 #f1f1f1;
        }

        /* Chrome, Edge, Safari */
        .table-responsive::-webkit-scrollbar {
            height: 12px;
            /* 🔥 bigger horizontal scroll */
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 6px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom-style.css') }}">
    @stack('styless')
    @stack('style')
    <script>
        let activepageurl = "@yield('pageurl')";
        window.isRtl = {{ $isRtl ?? false ? 'true' : 'false' }};
    </script>

</head>

<body>
    <!-- Start Switcher -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="switcher-canvas" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header border-bottom d-block p-0">
            <div class="d-flex align-items-center justify-content-between p-3">
                <h5 class="offcanvas-title text-default" id="offcanvasRightLabel">Switcher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <nav class="border-top border-block-start-dashed">
                <div class="nav nav-tabs nav-justified" id="switcher-main-tab" role="tablist">
                    <button class="nav-link active" id="switcher-home-tab" data-bs-toggle="tab"
                        data-bs-target="#switcher-home" type="button" role="tab" aria-controls="switcher-home"
                        aria-selected="true">Theme Styles</button>
                    <button class="nav-link" id="switcher-profile-tab" data-bs-toggle="tab"
                        data-bs-target="#switcher-profile" type="button" role="tab"
                        aria-controls="switcher-profile" aria-selected="false">Theme Colors</button>
                </div>
            </nav>
        </div>
        <div class="offcanvas-body">
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active border-0" id="switcher-home" role="tabpanel"
                    aria-labelledby="switcher-home-tab" tabindex="0">
                    <div class="">
                        <p class="switcher-style-head">Theme Color Mode:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-light-theme">
                                        Light
                                    </label>
                                    <input class="form-check-input" type="radio" name="theme-style"
                                        id="switcher-light-theme" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-dark-theme">
                                        Dark
                                    </label>
                                    <input class="form-check-input" type="radio" name="theme-style"
                                        id="switcher-dark-theme">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Directions:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-ltr">
                                        LTR
                                    </label>
                                    <input class="form-check-input" type="radio" name="direction"
                                        id="switcher-ltr" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-rtl">
                                        RTL
                                    </label>
                                    <input class="form-check-input" type="radio" name="direction"
                                        id="switcher-rtl">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Navigation Styles:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-vertical">
                                        Vertical
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-style"
                                        id="switcher-vertical" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-horizontal">
                                        Horizontal
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-style"
                                        id="switcher-horizontal">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="navigation-menu-styles">
                        <p class="switcher-style-head">Vertical & Horizontal Menu Styles:</p>
                        <div class="row switcher-style gx-0 pb-2 gy-2">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-click">
                                        Menu Click
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-menu-click">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-hover">
                                        Menu Hover
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-menu-hover">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icon-click">
                                        Icon Click
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-icon-click">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icon-hover">
                                        Icon Hover
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-icon-hover">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sidemenu-layout-styles">
                        <p class="switcher-style-head">Sidemenu Layout Styles:</p>
                        <div class="row switcher-style gx-0 pb-2 gy-2">
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-default-menu">
                                        Default Menu
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-default-menu" checked>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-closed-menu">
                                        Closed Menu
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-closed-menu">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icontext-menu">
                                        Icon Text
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-icontext-menu">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icon-overlay">
                                        Icon Overlay
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-icon-overlay">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-detached">
                                        Detached
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-detached">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-double-menu">
                                        Double Menu
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-double-menu">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Page Styles:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-regular">
                                        Regular
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-styles"
                                        id="switcher-regular" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-classic">
                                        Classic
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-styles"
                                        id="switcher-classic">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-modern">
                                        Modern
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-styles"
                                        id="switcher-modern">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Layout Width Styles:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-sm-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-full-width">
                                        Full Width
                                    </label>
                                    <input class="form-check-input" type="radio" name="layout-width"
                                        id="switcher-full-width" checked>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-boxed">
                                        Boxed
                                    </label>
                                    <input class="form-check-input" type="radio" name="layout-width"
                                        id="switcher-boxed">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Menu Positions:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-fixed">
                                        Fixed
                                    </label>
                                    <input class="form-check-input" type="radio" name="menu-positions"
                                        id="switcher-menu-fixed" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-scroll">
                                        Scrollable
                                    </label>
                                    <input class="form-check-input" type="radio" name="menu-positions"
                                        id="switcher-menu-scroll">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Header Positions:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-header-fixed">
                                        Fixed
                                    </label>
                                    <input class="form-check-input" type="radio" name="header-positions"
                                        id="switcher-header-fixed" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-header-scroll">
                                        Scrollable
                                    </label>
                                    <input class="form-check-input" type="radio" name="header-positions"
                                        id="switcher-header-scroll">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Loader:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-loader-enable">
                                        Enable
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-loader"
                                        id="switcher-loader-enable">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-loader-disable">
                                        Disable
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-loader"
                                        id="switcher-loader-disable" checked>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade border-0" id="switcher-profile" role="tabpanel"
                    aria-labelledby="switcher-profile-tab" tabindex="0">
                    <div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Menu Colors:</p>
                            <div class="d-flex switcher-style pb-2">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-white" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Light Menu" type="radio" name="menu-colors"
                                        id="switcher-menu-light">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-dark" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Dark Menu" type="radio" name="menu-colors"
                                        id="switcher-menu-dark" checked>
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Color Menu" type="radio" name="menu-colors"
                                        id="switcher-menu-primary">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-gradient"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Gradient Menu"
                                        type="radio" name="menu-colors" id="switcher-menu-gradient">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-transparent"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Transparent Menu"
                                        type="radio" name="menu-colors" id="switcher-menu-transparent">
                                </div>
                            </div>
                            <div class="px-4 pb-3 text-muted fs-11">Note:If you want to change color Menu dynamically
                                change from below Theme Primary color picker</div>
                        </div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Header Colors:</p>
                            <div class="d-flex switcher-style pb-2">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-white" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Light Header" type="radio"
                                        name="header-colors" id="switcher-header-light" checked>
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-dark" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Dark Header" type="radio"
                                        name="header-colors" id="switcher-header-dark">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Color Header" type="radio"
                                        name="header-colors" id="switcher-header-primary">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-gradient"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Gradient Header"
                                        type="radio" name="header-colors" id="switcher-header-gradient">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-transparent"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Transparent Header"
                                        type="radio" name="header-colors" id="switcher-header-transparent">
                                </div>
                            </div>
                            <div class="px-4 pb-3 text-muted fs-11">Note:If you want to change color Header dynamically
                                change from below Theme Primary color picker</div>
                        </div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Theme Primary:</p>
                            <div class="d-flex flex-wrap align-items-center switcher-style">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-1" type="radio"
                                        name="theme-primary" id="switcher-primary">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-2" type="radio"
                                        name="theme-primary" id="switcher-primary1">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-3" type="radio"
                                        name="theme-primary" id="switcher-primary2">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-4" type="radio"
                                        name="theme-primary" id="switcher-primary3">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-5" type="radio"
                                        name="theme-primary" id="switcher-primary4">
                                </div>
                                <div class="form-check switch-select ps-0 mt-1 color-primary-light">
                                    <div class="theme-container-primary"></div>
                                    <div class="pickr-container-primary" onchange="updateChartColor(this.value)">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Theme Background:</p>
                            <div class="d-flex flex-wrap align-items-center switcher-style">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-1" type="radio"
                                        name="theme-background" id="switcher-background">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-2" type="radio"
                                        name="theme-background" id="switcher-background1">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-3" type="radio"
                                        name="theme-background" id="switcher-background2">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-4" type="radio"
                                        name="theme-background" id="switcher-background3">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-5" type="radio"
                                        name="theme-background" id="switcher-background4">
                                </div>
                                <div
                                    class="form-check switch-select ps-0 mt-1 tooltip-static-demo color-bg-transparent">
                                    <div class="theme-container-background"></div>
                                    <div class="pickr-container-background"></div>
                                </div>
                            </div>
                        </div>
                        <div class="menu-image mb-3">
                            <p class="switcher-style-head">Menu With Background Image:</p>
                            <div class="d-flex flex-wrap align-items-center switcher-style">
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img1" type="radio"
                                        name="menu-background" id="switcher-bg-img">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img2" type="radio"
                                        name="menu-background" id="switcher-bg-img1">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img3" type="radio"
                                        name="menu-background" id="switcher-bg-img2">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img4" type="radio"
                                        name="menu-background" id="switcher-bg-img3">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img5" type="radio"
                                        name="menu-background" id="switcher-bg-img4">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center canvas-footer flex-nowrap gap-2">
                    <a href="javascript:void(0);" id="reset-all" class="btn btn-danger text-nowrap">Reset</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Switcher -->
    <!-- Loader -->
    <div id="loader">
        <img src="{{ asset('assets/images/common/loader.svg') }}" alt="">
    </div>
    <!-- Loader -->
    <div class="page">
        @include('admin.partial.header')
        @include('admin.partial.leftmenu')
        @yield('content')
        @include('admin.partial.footer')
        <div class="modal fade" id="header-responsive-search" tabindex="-1"
            aria-labelledby="header-responsive-search" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="input-group">
                            <input type="text" class="form-control border-end-0" placeholder="Search Anything ..."
                                aria-label="Search Anything ..." aria-describedby="button-addon2">
                            <button class="btn btn-primary" type="button" id="button-addon2"><i
                                    class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Scroll To Top -->
    <div class="scrollToTop">
        <span class="arrow"><i class="ti ti-arrow-narrow-up fs-20"></i></span>
    </div>
    <div id="responsive-overlay"></div>
    <!-- Scroll To Top -->
    <div id="pageLoader" class="loader-overlay">
        <div class="dot-circle" aria-label="Loading">
            <span style="--i:1"></span>
            <span style="--i:2"></span>
            <span style="--i:3"></span>
            <span style="--i:4"></span>
            <span style="--i:5"></span>
            <span style="--i:6"></span>
            <span style="--i:7"></span>
            <span style="--i:8"></span>
            <span style="--i:9"></span>
            <span style="--i:10"></span>
            <span style="--i:11"></span>
            <span style="--i:12"></span>
        </div>
    </div>
    <!-- Popper JS -->
    <script src="{{ asset('assets/admin/libs/@popperjs/core/umd/popper.min.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jqueryvalidation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jqueryvalidation/additional-methods.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/zabuto-calendar/js/zabuto_calendar.min.js') }}"></script>
    <!-- FullCalendar CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fullcalendar/main.min.css') }}">
    <!-- FullCalendar JS -->
    <script src="{{ asset('assets/plugins/fullcalendar/main.min.js') }}"></script>

    <!-- FullCalendar Locales (Arabic + others) -->
    <script src="{{ asset('assets/plugins/fullcalendar/locales-all.min.js') }}"></script>

    <script src="{{ asset('assets/plugins/jasny-bootstrap/js/jasny-bootstrap.min.js') }}"></script>
    {{-- <script src="{{ asset('/assets/plugins/jquery/jquery.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('/assets/plugins/jquery/jquery.min.js.bak') }}"></script> --}}
    {{-- <script src="{{ asset('/assets/plugins/jquery-validation/jquery-validation/dist/jquery.validate.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('/assets/plugins/jquery-validation/jquery-validation/dist/additional-methods.min.js') }}"> --}}
    <script src="{{ url('/assets/plugins/jasny-bootstrap/js/jasny-bootstrap.min.js') }}"></script>
    <script src="{{ url('assets/js/rwdImageMaps.js') }}"></script>
    <!-- Defaultmenu JS -->
    <script src="{{ asset('assets/admin/js/defaultmenu.min.js') }}"></script>
    <!-- Node Waves JS-->
    <script src="{{ asset('assets/admin/libs/node-waves/waves.min.js') }}"></script>
    <!-- Sticky JS -->
    <script src="{{ asset('assets/admin/js/sticky.js') }}"></script>
    <!-- Simplebar JS -->
    <script src="{{ asset('assets/admin/libs/simplebar/simplebar.min.js') }}"></script>
    <!-- Auto Complete JS -->
    <script src="{{ asset('assets/admin/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>
    <!-- Color Picker JS -->
    <script src="{{ asset('assets/admin/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>
    <!-- Date & Time Picker JS -->
    <script src="{{ asset('assets/admin/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <!-- Custom JS -->
    <script src="{{ asset('assets/admin/js/custom.js') }}"></script>
    <!-- Custom-Switcher JS -->
    <script src="{{ asset('assets/admin/js/custom-switcher.min.js') }}"></script>
    <!-- DataTables -->
    <script src="{{ url('assets/plugins/DataTables/datatables.min.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ url('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!-- jQuery Validation -->
    <script src="{{ url('assets/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>
    {{-- Funnel --}}
    <!-- Clockpicker -->
    <script src="{{ url('assets/plugins/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
    <script src="{{ url('assets/plugins/clockpicker/jquery-clockpicker.min.js') }}"></script>
    <!-- Datepicker -->
    <script src="{{ url('assets/plugins/bootstrap-datepicker/js/datepicker.min.js') }}"></script>
    <!-- Lightbox -->
    <script src="{{ asset('assets/plugins/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/crop-js/cropper.min.js') }}"></script>
    <script>
        window.addEventListener("load", function() {
            const loader = document.getElementById("pageLoader");
            if (!loader) return;
            loader.classList.add("hide");
            setTimeout(() => loader.remove(), 350);
        });
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".main-menu .slide.has-sub > a").forEach(function(menuItem) {
                menuItem.addEventListener("click", function(event) {
                    event.preventDefault(); // Prevent default link behavior
                    let parent = this.closest(".has-sub");
                    parent.classList.toggle("active");
                    // Hide other open menus (optional)
                    document.querySelectorAll(".main-menu .slide.has-sub").forEach(function(item) {
                        if (item !== parent) {
                            item.classList.remove("active");
                        }
                    });
                });
            });
        });
        $.validator.addMethod('filesize', function(value, element, param) {
            return this.optional(element) || (element.files[0].size <= param);
        }, 'File size must be less than {0}');

        function checkFileExtension(input) {
            const filePath = input.value;
            const allowedExtension = /(\.xlsx)$/i;
            const fileSizeLimit = 5242880;
            // Check extension
            if (!allowedExtension.exec(filePath)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid file type',
                    text: 'Please upload an Excel file (.xlsx).',
                    confirmButtonText: 'OK'
                });
                input.value = '';
                return false;
            }
            // Check file size
            const fileSize = input.files[0].size;
            if (fileSize > fileSizeLimit) {
                Swal.fire({
                    icon: 'error',
                    title: 'File too large',
                    text: 'File size must be less than 5MB.',
                    confirmButtonText: 'OK'
                });
                input.value = '';
                return false;
            }
            return true;
        }

        function validateFileType(input) {
            const file = input?.files?.[0];
            if (!file) return;
            const allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/heif', 'image/heic'];
            const allowedExtensions = ['jpeg', 'jpg', 'heif', 'heic'];
            const fileType = file.type.toLowerCase();
            const fileExtension = file.name.split('.').pop().toLowerCase();
            const parentDiv = input.closest(".fileinput");
            const errorMsg = parentDiv?.querySelector(".fileError");
            const isValidType = allowedMimeTypes.includes(fileType);
            const isValidExt = allowedExtensions.includes(fileExtension);
            if (!isValidType && !isValidExt) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: 'Please upload a JPG, JPEG, HEIF, or HEIC image!',
                    confirmButtonText: 'Okay'
                });
                input.value = "";
                errorMsg?.classList.remove("d-none");
            } else {
                errorMsg?.classList.add("d-none");
            }
        }
        /*
         * Menu Active dynamically based on pageurl
         */
        $(function() {
            var baseurl = "@yield('pageurl')";
            $('.leftmenu-color').each(function() {
                var $link = $(this);
                var href = $link.attr('href');
                if (!href) return;
                if (href === baseurl || baseurl.includes(href)) {
                    $link.closest('li.slides').addClass('active');
                    $link.parents('li.has-sub').each(function() {
                        $(this).addClass('parent-active active open');
                        if ($(this).parent().hasClass('main-menu')) {
                            $(this).addClass('top-parent');
                        }
                        $(this).children('ul.slide-menu').show();
                    });
                    setTimeout(function() {
                        $('.slide-menu').each(function() {
                            $(this).css({
                                transform: '',
                                left: '',
                                top: '',
                                position: ''
                            });
                        });
                        var activeItem = $('.slides.active');
                        if (activeItem.length) {
                            activeItem[0].scrollIntoView({
                                behavior: "smooth",
                                block: "center"
                            });
                        }
                    }, 400);
                }
            });
        });
        $(document).ready(function() {
            $('.select2').select2();
            $('.single-select').select2({
                theme: 'bootstrap4',
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
                allowClear: Boolean($(this).data('allow-clear')),
            });
            $('.multiple-select').select2({
                theme: 'bootstrap4',
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
                allowClear: Boolean($(this).data('allow-clear')),
            });
            flatpickr('.date_time', {
                dateFormat: 'd-m-Y H:i:S',
                enableTime: true,
                time_24hr: true,
            });
            var startDateFromBackend = "{{ isset($start_date_from_dashboard) ? $start_date_from_dashboard : '' }}";
            var endDateFromBackend = "{{ isset($end_date_from_dashboard) ? $end_date_from_dashboard : '' }}";
            var endDatepickersearch_filter = flatpickr('#enddatepickersearch', {
                dateFormat: "Y/m/d",
                altInput: true,
                altFormat: 'd-m-Y',
                allowInput: true,
                // minDate: startDateFromBackend ? new Date(startDateFromBackend) : new Date(),
                defaultDate: endDateFromBackend || null
            });
            flatpickr("#datepickersearch", {
                dateFormat: "Y/m/d",
                altInput: true,
                altFormat: 'd-m-Y',
                allowInput: true,
                maxDate: new Date(),
                defaultDate: startDateFromBackend || null,
                onChange: function(selectedDates) {
                    if (selectedDates.length > 0) {
                        var startDate = selectedDates[0];
                        var nextDay = new Date(startDate);
                        nextDay.setDate(nextDay.getDate() + 1);
                        endDatepickersearch_filter.set('minDate', nextDay);
                        endDatepickersearch_filter.clear();
                    }
                }
            });
            var endDatepickersearch = flatpickr('.enddatepickersearch', {
                dateFormat: "d-m-Y",
                altFormat: 'd-m-Y',
                minDate: startDateFromBackend ? new Date(startDateFromBackend) : new Date(),
                defaultDate: endDateFromBackend || null
            });
            flatpickr(".datepickersearch", {
                dateFormat: "d-m-Y",
                altFormat: 'd-m-Y',
                maxDate: new Date(),
                defaultDate: startDateFromBackend || null,
                onChange: function(selectedDates) {
                    if (selectedDates.length > 0) {
                        var startDate = selectedDates[0];
                        var nextDay = new Date(startDate);
                        nextDay.setDate(nextDay.getDate() + 1);
                        endDatepickersearch.set('minDate', nextDay);
                        endDatepickersearch.clear();
                    }
                }
            });
            flatpickr(".date-start-today", {
                dateFormat: "d-m-Y",
                minDate: "today",
                allowInput: true
            });
            flatpickr(".date-all", {
                dateFormat: "d-m-Y",
                allowInput: true
            });
            flatpickr(".date-six-month", {
                dateFormat: "d-m-Y",
                minDate: "today",
                maxDate: new Date(new Date().setMonth(new Date().getMonth() + 6)),
                allowInput: true
            });
            flatpickr(".date-7-days", {
                dateFormat: "d-m-Y",
                minDate: "today",
                maxDate: new Date().fp_incr(7), // flatpickr built-in date increment
                allowInput: true
            });
            flatpickr(".date-14days", {
                dateFormat: "d-m-Y",
                minDate: "today",
                maxDate: new Date(new Date().setDate(new Date().getDate() + 14)),
                allowInput: true
            });

            function timepickercall() {
                $(".clockpicker").clockpicker({
                    twelvehour: true,
                    placement: 'bottom',
                    autoclose: true,
                    donetext: 'Done',
                    'default': 'now'
                });
            }
            timepickercall();
            $(".date-year").datepicker({
                'format': "yyyy",
                'autoclose': true,
                'orientation': 'bottom',
                'todayHighlight': true,
                'minViewMode': "years"
            });
            $(".date-month").datepicker({
                'format': "M",
                'autoclose': true,
                'orientation': 'bottom',
                'todayHighlight': true,
                'minViewMode': 'months'
            });
            var toastMixin = Swal.mixin({
                toast: true,
                icon: 'success',
                title: 'General Title',
                animation: true,
                position: 'top-right',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
            @if ($message = Session::get('success'))
                toastMixin.fire({
                    icon: 'success',
                    animation: true,
                    title: '{{ $message }}',
                    showCloseButton: true,
                });
            @endif
            @if ($message = Session::get('error'))
                toastMixin.fire({
                    icon: 'error',
                    animation: true,
                    title: '{{ $message }}',
                    showCloseButton: true,
                });
            @endif
        });
    </script>

    <script>
        window.MONTH_TRANSLATIONS = {
            January: "{{ __('common.jan') }}",
            February: "{{ __('common.feb') }}",
            March: "{{ __('common.mar') }}",
            April: "{{ __('common.apr') }}",
            May: "{{ __('common.may') }}",
            June: "{{ __('common.jun') }}",
            July: "{{ __('common.jul') }}",
            August: "{{ __('common.aug') }}",
            September: "{{ __('common.sep') }}",
            October: "{{ __('common.oct') }}",
            November: "{{ __('common.nov') }}",
            December: "{{ __('common.dec') }}"
        };

        window.APEX_LOCALE = {
            name: "{{ $langid ?? 'en' }}",
            options: {
                months: [
                    "{{ __('common.jan') }}",
                    "{{ __('common.feb') }}",
                    "{{ __('common.mar') }}",
                    "{{ __('common.apr') }}",
                    "{{ __('common.may') }}",
                    "{{ __('common.jun') }}",
                    "{{ __('common.jul') }}",
                    "{{ __('common.aug') }}",
                    "{{ __('common.sep') }}",
                    "{{ __('common.oct') }}",
                    "{{ __('common.nov') }}",
                    "{{ __('common.dec') }}"
                ],
                shortMonths: [
                    "{{ __('common.jan') }}",
                    "{{ __('common.feb') }}",
                    "{{ __('common.mar') }}",
                    "{{ __('common.apr') }}",
                    "{{ __('common.may') }}",
                    "{{ __('common.jun') }}",
                    "{{ __('common.jul') }}",
                    "{{ __('common.aug') }}",
                    "{{ __('common.sep') }}",
                    "{{ __('common.oct') }}",
                    "{{ __('common.nov') }}",
                    "{{ __('common.dec') }}"
                ],
                toolbar: {
                    exportToSVG: "{{ __('common.download_svg') }}",
                    exportToPNG: "{{ __('common.download_png') }}",
                    exportToCSV: "{{ __('common.download_csv') }}",
                    menu: "{{ __('common.menu') }}",
                    selection: "{{ __('common.selection') }}",
                    selectionZoom: "{{ __('common.selection_zoom') }}",
                    zoomIn: "{{ __('common.zoom_in') }}",
                    zoomOut: "{{ __('common.zoom_out') }}",
                    pan: "{{ __('common.pan') }}",
                    reset: "{{ __('common.reset_zoom') }}"
                }
            }
        };
    </script>

    <script>
        document.addEventListener('click', function(e) {

            const submitBtn = e.target.closest('.submit-buttons');
            if (!submitBtn) return;

            const form = submitBtn.closest('form');
            if (!form) return;

            e.preventDefault();

            // ✅ ADD THIS BLOCK (SAFE FOR ALL PAGES)
            const name = submitBtn.getAttribute('name');
            const value = submitBtn.value;

            if (name) {
                // remove old temp inputs
                form.querySelectorAll('input[data-temp-btn]').forEach(el => el.remove());

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = name;
                hidden.value = value;
                hidden.setAttribute('data-temp-btn', 'true');

                form.appendChild(hidden);
            }

            if (typeof $ !== 'undefined' && $(form).data('validator')) {

                const validator = $(form).data('validator');

                if (!validator.form()) {
                    return;
                }

                if (validator.pendingRequest > 0) {

                    const wait = setInterval(function() {

                        if (validator.pendingRequest === 0) {

                            clearInterval(wait);

                            if (validator.form()) {
                                showSwal(submitBtn, form);
                            }

                        }

                    }, 100);

                    return;
                }
            }

            showSwal(submitBtn, form);
        });

        function showSwal(submitBtn, form) {

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to submit?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0cac1a',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {

                if (result.isConfirmed) {
                    submitBtn.disabled = true;
                    form.submit();
                }

            });

        }
    </script>


    <script>
        var deleteUrl = "{{ $delete_url ?? '' }}";
        $(document).on('click', '.recordDelete1', function() {
            if (!deleteUrl) return;

            var payload = $(this).data();

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: payload,

                        beforeSend: function() {
                            Swal.fire({
                                title: "Deleting...",
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Success",
                                text: response.msg,
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then(() => {
                                if ($.fn.DataTable.isDataTable('.datatable-list')) {
                                    $('.datatable-list').DataTable().ajax.reload(null,
                                        false);
                                } else {
                                    location.reload();
                                }
                            });
                        },
                        error: function() {
                            Swal.fire({
                                title: "Error",
                                text: "Something went wrong!",
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    });
                }
            });
        });
    </script>
    @stack('scripts')
    @stack('script')
</body>

</html>
