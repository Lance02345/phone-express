
            <header class="app-header">

                <!-- Start::main-header-container -->
                <div class="main-header-container container-fluid">

                    <!-- Start::header-content-left -->
                    <div class="header-content-left">

                        <!-- Start::header-element (mobile logo) -->
                        <div class="header-element d-lg-none">
                            <a href="{{ route('home') }}" class="header-logo mobile-brand" aria-label="Digital District Kenya home">
                                @include('layouts.components.landing.christmas-hat')
                                <img src="{{ asset('Images/digital-district-kenya-logo.png') }}" alt="Digital District Kenya" width="44" height="44">
                            </a>
                        </div>
                        <!-- End::header-element -->

                        <!-- Start::header-element -->
                        <div class="header-element">
                            <!-- Start::header-link -->
                            <a href="javascript:void(0);" class="sidemenu-toggle header-link" data-bs-toggle="sidebar">
                                <span class="open-toggle">
                                    <i class="ri-menu-3-line fs-20"></i>
                                </span>
                            </a>
                            <!-- End::header-link -->
                        </div>
                        <!-- End::header-element -->

                    </div>
                    <!-- End::header-content-left -->

                    <!-- Start::header-content-right -->
                    <div class="header-content-right">

                        <!-- Start::header-element -->
                        <div class="header-element align-items-center">
                            <!-- Start::header-link|switcher-icon -->
                            {{-- <div class="btn-list d-lg-none d-block">
                                <a href="{{url('signup-basic')}}" class="btn btn-primary-light">
                                    Sign Up
                                </a>
                                <button class="btn btn-icon btn-dark switcher-icon" data-bs-toggle="offcanvas" data-bs-target="#switcher-canvas">
                                    <i class="ri-settings-3-line"></i>
                                </button>
                            </div> --}}
                            <!-- End::header-link|switcher-icon -->
                        </div>
                        <!-- End::header-element -->

                    </div>
                    <!-- End::header-content-right -->

                </div>
                <!-- End::main-header-container -->

            </header>