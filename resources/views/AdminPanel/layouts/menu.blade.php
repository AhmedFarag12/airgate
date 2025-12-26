    <!--begin::Menu wrapper-->
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper overflow-scroll-x h-100">
        <!--begin::Scroll wrapper-->
        <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true"
            data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <span class="menu-bullet mx-3">
                            <i class="fas fa-tachometer-alt"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.dashboard') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>

                @if (auth()->user()->hasRole('superadmin'))
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['admins.index', 'admins.create', 'admins.edit']) ? 'active' : '' }}"
                            href="{{ route('admins.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-user-shield"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.admin') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif
                @if (auth()->user()->hasRole('superadmin'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['role.index', 'role.create', 'role.edit']) ? 'active' : '' }}"
                            href="{{ route('role.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-users-cog"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.role') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view notifications'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['notification.create', 'notification.edit', 'notification.index']) ? 'active' : '' }}"
                            href="{{ route('notification.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-bell"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.notifications') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif
                @if (auth()->user()->can('view airlines'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['airlines.index', 'airlines.create', 'airlines.edit']) ? 'active' : '' }}"
                            href="{{ route('airlines.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-regular fa-paper-plane"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.airlines') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view airports'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['airports.index', 'airports.create', 'airports.edit']) ? 'active' : '' }}"
                            href="{{ route('airports.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-cart-flatbed-suitcase"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.airports') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view countries'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['countries.index', 'countries.create', 'countries.edit']) ? 'active' : '' }}"
                            href="{{ route('countries.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-flag"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.countries') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view cities'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['cities.index', 'cities.create', 'cities.edit']) ? 'active' : '' }}"
                            href="{{ route('cities.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-city"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.cities') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif



                @if (auth()->user()->can('view employees'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['employees.index', 'employees.create', 'employees.edit']) ? 'active' : '' }}"
                            href="{{ route('employees.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-users"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.employees') }} <span
                                    class="badge badge-warning mx-2 text-white fs-100">{{ $data['employee_count'] }}</span></span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view flights'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['flights.index', 'flights.create', 'flights.edit']) ? 'active' : '' }}"
                            href="{{ route('flights.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-plane-up"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.flights') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif


                @if (auth()->user()->can('view cars'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['cars.index', 'cars.create', 'cars.edit']) ? 'active' : '' }}"
                            href="{{ route('cars.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-car"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.cars') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view opertatornames'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['operators.index', 'operators.create', 'operators.edit']) ? 'active' : '' }}"
                            href="{{ route('operators.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-circle-user"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.operators') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view loadernames'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['loaders.index', 'loaders.create', 'loaders.edit']) ? 'active' : '' }}"
                            href="{{ route('loaders.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-hard-hat"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.loaders') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

                @if (auth()->user()->can('view pages'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['pages.index', 'pages.edit']) ? 'active' : '' }}"
                            href="{{ route('pages.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fas fa-file-alt"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.pages') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif
                @if (auth()->user()->can('view messages'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['messages.index', 'messages.show']) ? 'active' : '' }}"
                            href="{{ route('messages.index') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-message"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.messages') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif


                @if (auth()->user()->can('view undertakings'))
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['undertakings.index', 'underakingst.show']) ? 'active' : '' }}"
                        href="{{ route('undertakings.index') }}">
                        <span class="menu-bullet mx-3">
                            <i class="fa-solid fa-handshake"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.undertakings') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif

                @if (auth()->user()->can('update settings'))
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link {{ in_array(Route::currentRouteName(), ['settings.edit']) ? 'active' : '' }}"
                            href="{{ route('settings.edit') }}">
                            <span class="menu-bullet mx-3">
                                <i class="fa-solid fa-gear"></i>
                            </span>
                            <span class="menu-title">{{ __('lang.settings') }}</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                @endif

            </div>
        </div>
    </div>
<style>
    .menu-item {
    margin: 0.25rem 0;
}

.menu-link {
    display: flex;
    align-items: center;
    /* padding: 0.75rem .5rem; */
    color: #5E6278;
    border-radius: 0.475rem;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
}

.menu-link:hover {
    /* background-color: #F4F6FA; */
    color: #fff;
}

.menu-link:hover .menu-bullet i {
    color: #fff;
}

.menu-link.active {
    /* background-color: #EEF6FF; */
    color: #fff;
}

.menu-link.active .menu-bullet i {
    color: #fff;
}

.menu-bullet {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
}

.menu-bullet i {
    font-size: 1.25rem;
    color: #5E6278;
    transition: all 0.3s ease;
}

.menu-title {
    font-weight: 500;
    font-size: 1rem;
    transition: color 0.3s ease;
}

/* Badge styles */
.badge.badge-warning {
    /* background-color: #FFF4DE; */
    color: #FFA800;
    font-size: 0.85rem;
    font-weight: 500;
    padding: 0.35rem 0.675rem;
    border-radius: 0.475rem;
}

/* Scroll customization */
.scroll-y {
    overflow-y: auto;
}

.scroll-y::-webkit-scrollbar {
    width: 0.4rem;
}

.scroll-y::-webkit-scrollbar-track {
    background-color: transparent;
}

.scroll-y::-webkit-scrollbar-thumb {
    /* background-color: #E4E6EF; */
    border-radius: 0.4rem;
}

.scroll-y::-webkit-scrollbar-thumb:hover {
    background-color: #B5B5C3;
}

/* Menu wrapper styles */
.app-sidebar-wrapper {
    /* background-color: #ffffff; */
    box-shadow: 0 0 20px 0 rgba(76, 87, 125, 0.02);
}

/* Menu container styles */
.menu.menu-column {
    padding: 0.25rem;
}

/* Sub menu indentation */
.menu-sub-indention .menu-item .menu-item {
    margin-left: 1.25rem;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .app-sidebar-wrapper {
        max-width: 100%;
    }

    .menu-title {
        font-size: 0.95rem;
    }

    .menu-bullet i {
        font-size: 1.15rem;
    }
}
</style>
