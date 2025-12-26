@isset($operator)
    @method('PUT')
    <input type="hidden" value="{{ $operator->id }}" name="id">
@endisset
@csrf

<div class="card-body border-top p-9">

    <div class="tab-content mt-5" id="myTabContent">

        <!-- Operator Name -->
        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">

            <div class="row mb-3">
                <label class="col-lg-4 col-form-label required fw-semibold fs-6">Operator Name</label>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-12 fv-row fv-plugins-icon-container">
                            <input type="text" name="opertor_name"
                                class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                placeholder="Enter Operator Name"
                                value="{{ old('opertor_name', isset($operator) ? $operator->opertor_name : '') }}">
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
