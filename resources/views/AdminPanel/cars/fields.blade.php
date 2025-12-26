@isset($car)
    @method('PUT')
    <input type="hidden" value="{{ $car->id }}" name="id">
@endisset
@csrf

<div class="card-body border-top p-9">


    {{-- <ul class="nav nav-light-success nav-pills" id="myTab" role="tablist">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <li class="nav-item" data-bs-toggle="tab">
                <a class="nav-link {{ LaravelLocalization::getCurrentLocale() == $name ? 'active' : '' }}"
                    id="{{ $name }}-tab" data-bs-toggle="tab" href="#{{ $name }}" role="tab"
                    aria-controls="{{ $name }}"
                    aria-selected="{{ LaravelLocalization::getCurrentLocale() == $name ? 'true' : 'false' }}">{{ $value['native'] }}</a>
            </li>
        @endforeach
    </ul> --}}

    {{-- <div class="tab-content mt-5" id="myTabContent">
        @foreach (LaravelLocalization::getSupportedLocales() as $name => $value)
            <div class="tab-pane fade {{ LaravelLocalization::getCurrentLocale() == $name ? 'show active' : '' }}"
                id="{{ $name }}" role="tabpanel" aria-labelledby="{{ $name }}-tab">

                <!-- Title Input Group -->
                <div class="row mb-3">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.driver_name') }}</label>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 fv-row fv-plugins-icon-container">
                                <input type="text" name="{{ $name }}[driver_name]"
                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                 placeholder="{{ __('lang.driver_name') }}"
                                 value="{{ old($name . '.driver_name', isset($vehicle) ? $vehicle->getTranslation($name)->driver_name : '') }}">
                                <div
                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div> --}}

    <div class="row mb-3">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.name') }}</label>
        <div class="col-lg-8">
            <input type="string" name="name" class="form-control form-control-lg form-control-solid"
                placeholder="Enter Driver Name" value="{{ old('name', $car->name ?? '') }}">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.Truck_Number') }}</label>
        <div class="col-lg-8">
            <input type="string" name="truck_number" class="form-control form-control-lg form-control-solid"
                placeholder="Enter the car Number" value="{{ old('truck_number', $car->truck_number ?? '') }}">
        </div>
    </div>


    <div class="row mb-3">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.phone') }}</label>
        <div class="col-lg-8">
            <input type="string" name="phone" class="form-control form-control-lg form-control-solid"
                placeholder="Enter phone Number" value="{{ old('phone', $car->phone ?? '') }}">
        </div>
    </div>

    <div class="row mb-3">
        <label
            class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.Security_Inspector_Name') }}</label>
        <div class="col-lg-8">
            <input type="string" name="security_inspector_name" class="form-control form-control-lg form-control-solid"
                placeholder="Enter security_inspector_name"
                value="{{ old('security_inspector_name', $car->security_inspector_name ?? '') }}">
        </div>
    </div>

    <div class="row mb-3">
        <label
            class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.driver_id') }}</label>
        <div class="col-lg-8">
            <input type="string" name="driver_id" class="form-control form-control-lg form-control-solid"
                placeholder="Enter driver_id"
                value="{{ old('driver_id', $car->driver_id ?? '') }}">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.Truck_code') }}</label>
        <div class="col-lg-8">
            <input type="string" name="truck_code" class="form-control form-control-lg form-control-solid"
                placeholder="Enter Truck_code" value="{{ old('truck_code', $car->truck_code ?? '') }}">
        </div>
    </div>

    <!-- Type Select Dropdown -->
    <div class="row mb-3">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.type') }}</label>
        <div class="col-lg-8">
            <select name="type" class="form-control form-control-lg form-control-solid">
                <option value="0" {{ old('type', $car->type ?? '') == 0 ? 'selected' : '' }}>
                    {{ __('lang.Hotel Car') }}</option>
                <option value="1" {{ old('type', $car->type ?? '') == 1 ? 'selected' : '' }}>
                    {{ __('lang.Airport Truck') }}</option>
            </select>
        </div>
    </div>


    <!-- Image Upload Field -->
    <!--begin::Input group-->
    {{-- <div class="fv-row mb-10 fv-plugins-icon-container">
    <!--begin::Label-->
    <label class="d-block fw-semibold fs-6 mb-5">
        <span class="required">{{ __('lang.photo') }}</span>
    </label>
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
    <!--end::Image input placeholder-->
    <!--begin::Image input-->
    <div class="image-input image-input-empty image-input-outline image-input-placeholder"
        data-kt-image-input="true">
        <!--begin::Preview existing avatar-->
        <div class="image-input-wrapper w-125px h-125px"
            @isset($country->image)
                style='background-image:url({{ $country->image }})'@endisset>
        </div>
        <!--end::Preview existing avatar-->
        <!--begin::Label-->
        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
            data-kt-image-input-action="change" data-bs-toggle="tooltip" aria-label="Change avatar"
            data-bs-original-title="Change avatar" data-kt-initialized="1">
            <i class="ki-duotone ki-pencil fs-7">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <!--begin::Inputs-->
            <input type="file" name="image" accept=".png, .jpg, .jpeg">
            <input type="hidden" name="avatar_remove">
            <!--end::Inputs-->
        </label>
        <!--end::Label-->
        <!--begin::Cancel-->
        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
            data-kt-image-input-action="cancel" data-bs-toggle="tooltip" aria-label="Cancel avatar"
            data-bs-original-title="Cancel avatar" data-kt-initialized="1">
            <i class="ki-duotone ki-cross fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </span>
        <!--end::Cancel-->
        <!--begin::Remove-->
        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
            data-kt-image-input-action="remove" data-bs-toggle="tooltip" aria-label="Remove avatar"
            data-bs-original-title="Remove avatar" data-kt-initialized="1">
            <i class="ki-duotone ki-cross fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </span>
        <!--end::Remove-->
    </div>
    <!--end::Image input-->
    <!--begin::Hint-->
    <div class="form-text">{{ __('lang.allowedsettingtypes') }}</div>
    <!--end::Hint-->
    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
</div> --}}
    <!--end::Input group-->
    <!-- End Image Upload Field -->
</div>
