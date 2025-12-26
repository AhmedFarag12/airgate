@isset($loader)
    @method('PUT')
    <input type="hidden" value="{{ $loader->id }}" name="id">
@endisset
@csrf

<div class="card-body border-top p-9">

    <div class="tab-content mt-5" id="myTabContent">

        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">

            <!-- Title Input Group -->
            <div class="row mb-3">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">Loader Name</label>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                            <input type="text" name="loader_name"
                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                placeholder="Enter Loader Name"
                                value="{{ old('loader_name', isset($loader) ? $loader->loader_name : '') }}">
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
