@isset($city)
    @method('PUT')
    <input type="hidden" value="{{ $city->id }}" name="id">
@endisset
@csrf

<div class="card-body border-top p-9">


    <ul class="nav nav-light-success nav-pills" id="myTab" role="tablist">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <li class="nav-item" data-bs-toggle="tab">
                <a class="nav-link {{ LaravelLocalization::getCurrentLocale() == $name ? 'active' : '' }}"
                    id="{{ $name }}-tab" data-bs-toggle="tab" href="#{{ $name }}" role="tab"
                    aria-controls="{{ $name }}"
                    aria-selected="{{ LaravelLocalization::getCurrentLocale() == $name ? 'true' : 'false' }}">{{ $value['native'] }}</a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content mt-5" id="myTabContent">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <div class="tab-pane fade {{ LaravelLocalization::getCurrentLocale() == $name ? 'show active' : '' }}"
                id="{{ $name }}" role="tabpanel" aria-labelledby="{{ $name }}-tab">

                <!-- Title Input Group -->
                <div class="row mb-3">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.title') }}</label>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <input type="text" name="{{ $name }}[title]"
                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                    placeholder="{{ __('lang.title') }}"
                                    value="{{ old($name . '.title', isset($city) ? $city->getTranslation($name)->title : '') }}">
                                <div
                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- Image Upload Field -->
    <!--begin::Input group-->
    <div class="fv-row mb-10 fv-plugins-icon-container">
        <!--begin::Label-->
        {{-- <label class="d-block fw-semibold fs-6 mb-5">
        <span class="required">{{ __('lang.photo') }}</span>
    </label> --}}
        <!--end::Label-->
        <!--begin::Image input placeholder-->
        <style>
            .image-input-placeholder {
                background-image: url({{ asset('assets/media/svg/files/blank-image.svg') }})
            }

            [data-bs-theme="dark"] .image-input-placeholder {
                background-image: url({{ asset('assets/media/svg/files/blank-image-dark.svg') }});
            }
        </style>

        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>

        <label for="country">{{ __('lang.country') }}</label>
        <select name="country_id" id="country" class="select2">
            @foreach ($countries as $country)
                <option value="{{ $country->id }}"
                    {{ isset($city) && $city->country_id == $country->id ? 'selected' : '' }}>{{ $country->title }}
                </option>
            @endforeach
        </select>

    </div>
    <!--end::Input group-->
    <!-- End Image Upload Field -->
</div>
