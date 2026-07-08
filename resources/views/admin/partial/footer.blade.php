 <!-- Footer Start -->
 <footer class="footer mt-auto py-3 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="flex-grow-1 text-left">
                <span class="text-muted">
                    {{ __('administration.copyright') }} &copy; <span id="year"></span>
                    <a href="javascript:void(0);" class="text-dark fw-medium">{{ env('APP_NAME') }}</a>
                   {{__('administration.allrightreserved')}}
                </span>
            </div>
            <p class="mb-0 d-flex align-items-center">
                <img src="{{ url('/assets/images/login-images/logo-img.png') }}" style="width: 50px; margin-right: 5px;">
                {{ __('administration.powered_by') }}
            </p>
        </div>
    </div>
</footer>

<!-- Footer End -->
