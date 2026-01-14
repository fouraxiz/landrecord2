

<section class="py-lg-3 text-light footer-widget" style="background-color: #212129 !important;">
    <!-- footer widgets-->
    <div class="container d-none d-lg-block">
        <div class="row">

            <div class="col-md-6 d-flex align-items-center">
                <a href="{{ route('home') }}" class="d-block">
                    @if(get_setting('footer_logo') != null)
                    <img class="lazyload h-45px" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ uploaded_asset(get_setting('footer_logo')) }}" alt="{{ env('APP_NAME') }}" height="45">
                    @else
                    <img class="lazyload h-45px" src="{{ static_asset('assets/img/placeholder-rect.jpg') }}" data-src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}" height="45">
                    @endif
                </a>
            </div>

            <!-- Quick links -->
            <div class="col-md-3">
                <div class="text-center text-sm-left mt-4">
                    <h4 class="fs-14 text-secondary text-uppercase fw-700 mb-3">
                        {{ get_setting('widget_one',null,App::getLocale()) }}
                    </h4>
                    <ul class="list-unstyled">
                        @if ( get_setting('widget_one_labels',null,App::getLocale()) != null )
                        @foreach (json_decode( get_setting('widget_one_labels',null,App::getLocale()), true) as $key => $value)
                        @php
                        $widget_one_links = '';
                        if(isset(json_decode(get_setting('widget_one_links'), true)[$key])) {
                        $widget_one_links = json_decode(get_setting('widget_one_links'), true)[$key];
                        }
                        @endphp
                        <li class="mb-2">
                            <a href="{{ $widget_one_links }}" class="fs-13 text-soft-light animate-underline-white">
                                {{ $value }}
                            </a>
                        </li>
                        @endforeach
                        @endif
                        <li>
                          
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contacts -->
            <div class="col-md-3">
                <div class="text-center text-sm-left mt-4">
                    <h4 class="fs-14 text-secondary text-uppercase fw-700 mb-3">{{ translate('Contacts') }}</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <p class="fs-13 text-secondary mb-1">{{ translate('Address') }}</p>
                            <p class="fs-13 text-soft-light">{{ get_setting('contact_address',null,App::getLocale()) }}</p>
                        </li>
                        <li class="mb-2">
                            <p class="fs-13 text-secondary mb-1">{{ translate('Phone') }}</p>
                            <p class="fs-13 text-soft-light">{{ get_setting('contact_phone') }}</p>
                        </li>
                        <li class="mb-2">
                            <p class="fs-13 text-secondary mb-1">{{ translate('Email') }}</p>
                            <p class="">
                                <a href="mailto:{{ get_setting('contact_email') }}" class="fs-13 text-soft-light hov-text-primary">{{ get_setting('contact_email')  }}</a>
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</section>


<!-- FOOTER -->
<footer class="pt-3 pb-7 pb-xl-3 bg-black text-soft-light">
    <div class="container">
        <div class="row align-items-center py-3">
            <!-- Copyright -->
            <div class="col-lg-6 order-1 order-lg-0">
                <div class="text-center text-lg-left fs-14" current-verison="{{get_setting("current_version")}}">
                    {!! get_setting('frontend_copyright_text', null, App::getLocale()) !!}
                </div>
            </div>
        </div>
    </div>
</footer>