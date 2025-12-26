@isset($employee)
    @method('PUT')
    <input type="hidden" value="{{ $employee->id }}" name="id">
@endisset
@csrf
<div class="card-body border-top p-9">
    <!--begin::Input group-->
    <div class="row mb-6">
        <!--begin::Label-->
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.name') }}</label>
        <!--end::Label-->
        <!--begin::Col-->
        <div class="col-lg-8">
            <!--begin::Row-->
            <div class="row">
                <!--begin::Col-->
                <div class="col-lg-12 fv-row fv-plugins-icon-container">
                    <input type="text" name="name"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                        placeholder="{{ __('lang.name') }}" value="{{ old('name', $employee->name ?? '') }}">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Input group-->
    <!--begin::Input group-->
    <div class="row mb-6">
        <!--begin::Label-->
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.email') }}</label>
        <!--end::Label-->

        <!--begin::Col-->
        <div class="col-lg-8">
            <!--begin::Row-->
            <div class="row">
                <!--begin::Col-->
                <div class="col-lg-12 fv-row fv-plugins-icon-container">
                    <input type="email" name="email"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                        placeholder="{{ __('lang.email') }}" value="{{ old('email', $employee->email ?? '') }}">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Col-->
    </div>


    <!--begin::Input group-->
    <div class="row mb-6">
        <label class="col-lg-4 col-form-label required fw-semibold fs-6 ">{{ __('lang.job_title') }}</label>
        <div class="col-lg-8">
            <select name="job_title" id="job_title" class="form-control form-control-lg form-control-solid">
                @foreach (App\Models\Employee::JOB_TITLES as $key => $title)
                    <option value="{{ $key }}"
                        {{ old('job_title', $employee->job_title ?? '') == $key ? 'selected' : '' }}>
                        {{ __($title) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>


    <!-- Airport Field -->
    <div class="row mb-6 airport-field" style="display: none; ">
        <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.airport') }}</label>
        <div class="col-lg-8">
            <select name="airport_id" class="form-control form-control-lg form-control-solid ">
                @foreach ($airports as $airport)
                    <option value="{{ $airport->id }}"
                        {{ old('airport_id', $employee->airport_id ?? '') == $airport->id ? 'selected' : '' }}>
                        {{ $airport->title }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Airline Field -->
    <div class="row mb-6 airline-field" style="display: none;">
        <label class="col-lg-4 col-form-label fw-semibold fs-6">{{ __('lang.airline') }}</label>
        <div class="col-lg-8">
            <select name="airline_id" class="form-control form-control-lg form-control-solid">
                @foreach ($airlines as $airline)
                    <option value="{{ $airline->id }}"
                        {{ old('airline_id', $employee->airline_id ?? '') == $airline->id ? 'selected' : '' }}>
                        {{ $airline->title }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>




    <div class="row mb-6">
        <!--begin::Label-->
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.phone') }}</label>
        <!--end::Label-->

        <!--begin::Col-->
        <div class="col-lg-8">
            <!--begin::Row-->
            <div class="row">
                <!--begin::Col-->
                <div class="col-lg-12 fv-row fv-plugins-icon-container">
                    <input type="phone" name="phone"
                        class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                        placeholder="{{ __('lang.phone') }}" value="{{ old('phone', $employee->phone ?? '') }}">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->

            <!--begin::Row-->

            <!--end::Row-->
        </div>
        <!--end::Col-->


    </div>

    <div class="row mb-6">
        <!--begin::Label-->
        <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.status') }}</label>
        <!--end::Label-->

        <!--begin::Col-->
        <div class="col-lg-8">
            <!--begin::Row-->
            <div class="row">

                <select name="status" id="" class="select2">
                    <option value="1">{{ __('lang.active') }}</option>
                    <option value="0">{{ __('lang.inactive') }}</option>
                </select>
                <!--end::Row-->

            </div>
            <!--end::Col-->
        </div>

    <div class="form-group" id="supervisor-field" style="display: none;">
        <div class="form-group">
            <label for="is_supervisor">
                <input
                    type="checkbox"
                    name="is_supervisor"
                    id="is_supervisor"
                    value="1"
                    {{ old('is_supervisor', $employee->is_supervisor ?? false) ? 'checked' : '' }}>
                {{ __('Supervisor') }}
            </label>
        </div>
    </div>

        <!--begin::Input group-->
        <div class="row mb-6">
            <!--begin::Label-->
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.password') }}</label>
            <!--end::Label-->

            <!--begin::Col-->
            <div class="col-lg-8">
                <!--begin::Row-->
                <div class="row">
                    <!--begin::Col-->
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">

                        <!--begin::Wrapper-->
                        <div class="mb-1">
                            <!--begin::Input wrapper-->
                            <div class="position-relative mb-3">
                                <input class="form-control bg-transparent" type="password"
                                    placeholder="{{ __('lang.password') }}" name="password" autocomplete="off">
                            </div>
                            <!--end::Input wrapper-->
                        </div>
                        <!--end::Wrapper-->
                        <div
                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                        </div>
                        <div
                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Input group-->
        <!--begin::Input group-->
        <div class="row mb-6">
            <!--begin::Label-->
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.rpassword') }}</label>
            <!--end::Label-->
            <!--begin::Col-->
            <div class="col-lg-8">
                <!--begin::Row-->
                <div class="row">
                    <!--begin::Col-->
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <input type="password" name="confirm-password"
                            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                            placeholder="{{ __('lang.rpassword') }}" >
                        <div
                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Input group-->

        <!-- Show Password Checkbox for Password Field -->
        <div class="row mb-6">
            <!--begin::Label-->
            <label class="form-check-label" for="showPassword">{{ __('lang.show_password') }}</label>
            <!--end::Label-->
            <!--begin::Col-->
            <div class="col-lg-8">
                <!--begin::Row-->
                <div class="row">
                    <!--begin::Col-->
                    <div class="col-lg-12 fv-row fv-plugins-icon-container">
                        <div class="mb-1">
                            <div class="position-relative mb-3">
                                <input type="checkbox" id="showPassword"
                                    class="position-absolute top-50 translate-middle-y me-3 mb-1 fs-6">
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Col-->
        </div>
            <!-- Image Upload Field -->
                    <!--begin::Input group-->
                    <div class="fv-row mb-10 fv-plugins-icon-container">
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
                                @isset($employee->image)
                style='background-image:url({{ $employee->image }})'@endisset>
                            </div>
                            <!--end::Preview existing avatar-->
                            <!--begin::Label-->
                            <label
                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                aria-label="Change avatar" data-bs-original-title="Change avatar"
                                data-kt-initialized="1">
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
                                data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                aria-label="Cancel avatar" data-bs-original-title="Cancel avatar"
                                data-kt-initialized="1">
                                <i class="ki-duotone ki-cross fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </span>
                            <!--end::Cancel-->
                            <!--begin::Remove-->
                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                aria-label="Remove avatar" data-bs-original-title="Remove avatar"
                                data-kt-initialized="1">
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
                        <div
                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                        </div>
                    </div>
                    <!--end::Input group-->
                    <!-- End Image Upload Field -->

    </div>


    <script>
        $(document).ready(function() {
            $('#js-example-basic').select2({
                placeholder: "{{ __('lang.select') }}",
                allowClear: true
            });
        });
        const jobTitleSelect = document.getElementById('job_title');
        const airportField = document.querySelector('.airport-field');
        const airlineField = document.querySelector('.airline-field');
        const showPassword = document.getElementById('showPassword');
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmPasswordInput = document.querySelector('input[name="confirm-password"]');

        showPassword.addEventListener('change', function() {
            if (this.checked) {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
            if (this.checked) {
                confirmPasswordInput.type = "text";
            } else {
                confirmPasswordInput.type = "password";
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            jobTitleSelect.addEventListener('change', toggleFields);
            toggleFields(); // Initial call to set fields based on the current selection
        });

        function toggleFields() {
            const jobTitle = jobTitleSelect.value;
            // Reset fields
            airportField.style.display = 'none';
            airlineField.style.display = 'none';

            // Conditionally display fields based on job title
            if (jobTitle == '1') {
                airportField.style.display = 'flex';
                document.querySelector('[name="airport_id"]').required = true;
                document.querySelector('[name="airline_id"]').required = false;
            } else if (jobTitle == '2') {
                airportField.style.display = 'flex';
                airlineField.style.display = 'flex';
                document.querySelector('[name="airport_id"]').required = true;
                document.querySelector('[name="airline_id"]').required = true;
            } else {
                document.querySelector('[name="airport_id"]').required = false;
                document.querySelector('[name="airline_id"]').required = false;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
        const jobTitleSelect = document.getElementById('job_title');
        const supervisorField = document.getElementById('supervisor-field');

        function toggleSupervisorField() {
            if (jobTitleSelect.value === '0') {
                supervisorField.style.display = 'block';
            } else {
                supervisorField.style.display = 'none';
            }
        }

        // Initial check
        toggleSupervisorField();

        // Listen for changes
        jobTitleSelect.addEventListener('change', toggleSupervisorField);
    });
    </script>
