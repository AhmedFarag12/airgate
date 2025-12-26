@isset($settings)
    @method('PUT')
    <input type="hidden" value="{{ $settings->id }}" name="id">
@endisset
@csrf
<div class="card-body border-top p-9">
    <!-- Tabs Navigation -->
    <ul class="nav nav-light-success nav-pills" id="myTab" role="tablist">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <li class="nav-item">
                <a class="nav-link {{ LaravelLocalization::getCurrentLocale() == $name ? 'active' : '' }}"
                   id="{{ $name }}-tab"
                   data-bs-toggle="tab"
                   href="#{{ $name }}"
                   role="tab"
                   aria-controls="{{ $name }}"
                   aria-selected="{{ LaravelLocalization::getCurrentLocale() == $name ? 'true' : 'false' }}">
                   {{ $value['native'] }}
                </a>
            </li>
        @endforeach
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content mt-5" id="myTabContent">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <div class="tab-pane fade {{ LaravelLocalization::getCurrentLocale() == $name ? 'show active' : '' }}"
                 id="{{ $name }}"
                 role="tabpanel"
                 aria-labelledby="{{ $name }}-tab">

                <!-- Manager Name -->
                <div class="row mb-3">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                        {{ __('lang.manager_name') }}
                    </label>
                    <div class="col-lg-8">
                        <input type="text"
                               name="{{ $name }}[manager_name]"
                               class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                               placeholder="{{ __('lang.manager_name') }}"
                               value="{{ old($name . '.manager_name', $settings->translateOrNew($name)->manager_name ?? '') }}">
                    </div>
                </div>

                <!-- Company Name -->
                <div class="row mb-3">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">
                        {{ __('lang.company_name') }}
                    </label>
                    <div class="col-lg-8">
                        <input type="text"
                               name="{{ $name }}[company_name]"
                               class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                               placeholder="{{ __('lang.company_name') }}"
                               value="{{ old($name . '.company_name', $settings->translateOrNew($name)->company_name ?? '') }}">
                    </div>
                </div>

            </div>
        @endforeach
    </div>
    <hr>
</div>
