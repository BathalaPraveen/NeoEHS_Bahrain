        <!-- Start::app-sidebar -->
        <aside class="app-sidebar sticky" id="sidebar">
            <!-- Start::main-sidebar-header -->
            {{-- <div class="main-sidebar-header">
                <a href="{{ admin_url('home') }}" class="header-logo">
                    <img src="{{ asset('assets/admin/images/brand-logos/logo.png') }}" alt="logo" class="desktop-logo">
                    <img src="{{ asset('assets/admin/images/brand-logos/logo-short.png') }}" alt="logo"
                        class="toggle-dark">
                    <img src="{{ asset('assets/admin/images/brand-logos/logo.png') }}" alt="logo"
                        class="desktop-dark">
                    <img src="{{ asset('assets/admin/images/brand-logos/logo-short.png') }}" alt="logo"
                        class="toggle-logo">
                    <img src="{{ asset('assets/admin/images/brand-logos/logo.png') }}" alt="logo"
                        class="toggle-white">
                    <img src="{{ asset('assets/admin/images/brand-logos/logo.png') }}" alt="logo"
                        class="desktop-white">
                </a>
            </div> --}}

            <div class="main-sidebar-header">
                <a href="{{ admin_url('home') }}" class="header-logo">
                    @if(isset($currentlanguage) && $currentlanguage->short_name == 'ar')
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-rtl.png') }}" alt="logo" class="desktop-logo">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-short.png') }}" alt="logo" class="toggle-dark">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-rtl.png') }}" alt="logo" class="desktop-dark">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-short.png') }}" alt="logo" class="toggle-logo">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-rtl.png') }}" alt="logo" class="toggle-white">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-rtl.png') }}" alt="logo" class="desktop-white">
                    @else
                        <img src="{{ asset('assets/admin/images/brand-logos/logo.svg') }}" alt="logo" class="desktop-logo">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-short.png') }}" alt="logo" class="toggle-dark">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo.svg') }}" alt="logo" class="desktop-dark">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo-short.png') }}" alt="logo" class="toggle-logo">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo.svg') }}" alt="logo" class="toggle-white">
                        <img src="{{ asset('assets/admin/images/brand-logos/logo.svg') }}" alt="logo" class="desktop-white">
                    @endif

                </a>
            </div>
            <!-- End::main-sidebar-header -->
            <!-- Start::main-sidebar -->
            <div class="main-sidebar" id="sidebar-scroll">
                <!-- Start::nav -->
                <nav class="main-menu-container nav nav-pills flex-column sub-open">
                    <div class="slide-left" id="slide-left">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24"
                            viewBox="0 0 24 24">
                            <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                        </svg>
                    </div>
                    {!! $left_menu !!}
                    <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                            width="24" height="24" viewBox="0 0 24 24">
                            <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                        </svg></div>
                </nav>
                <!-- End::nav -->
            </div>
            <!-- End::main-sidebar -->
        </aside>
        <!-- End::app-sidebar -->
