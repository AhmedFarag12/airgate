@extends('AdminPanel.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Selection Form Card -->
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card custom-card shadow">
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #831116;">
                    <h5 class="mb-0 text-white">
                        <i class="fas fa-plane me-2"></i>Select Flight
                    </h5>
                </div>
                <div class="card-body" style="background-color: #fff;">
                    <form action="{{ route('undertakings.index') }}" method="GET" id="selectionForm">
                        <div class="mb-3">
                            <select class="form-select form-select-lg custom-select" id="flight_id" name="flight_id" required onchange="this.form.submit()">
                                @foreach($flights as $flight)
                                    <option value="{{ $flight->id }}"
                                            {{ request('flight_id') == $flight->id ? 'selected' : '' }}>
                                        Flight #{{ $flight->flight_number }} - {{ $flight->flight_date }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    @if($selectedFlight)
        <div class="mt-4">
            <div class="flight-header mb-4">
                <h4 class="text-center">
                    <i class="fas fa-plane-departure me-2" style="color: #831116;"></i>
                    Flight #{{ $selectedFlight->flight_number }}
                    <small class="text-muted">({{ $selectedFlight->flight_date }})</small>
                </h4>
            </div>

            @if($undertakingsBycar->count() > 0)
                @foreach($undertakingsBycar as $carId => $carUndertakings)
                    <div class="card custom-card mb-4">
                        <div class="car-header">
                            <h5 class="mb-0 d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-car me-2"></i>
                                    Car: {{ $carUndertakings->first()->car->truck_number }}
                                </span>
                                <a href="{{ route('undertakings.car.pdf', ['carId' => $carId, 'flightId' => $selectedFlight->id]) }}"
                                   class="btn custom-btn-outline">
                                    <i class="fas fa-download me-1"></i> Download PDF
                                </a>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table">
                                    <thead>
                                        <tr>
                                            <th>Employee</th>
                                            <th>Screening Info</th>
                                            <th>Seal Numbers</th>
                                            <th>Staff</th>
                                            <th>Documents</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($carUndertakings as $undertaking)
                                        <tr>
                                            <td>
                                                <span class="employee-name">{{ $undertaking->employee->name ?? 'N/A' }}</span>
                                            </td>
                                            <td>
                                                <div class="info-group">
                                                    <span><i class="fas fa-calendar-alt text-burgundy"></i> {{ $undertaking->screening_date }}</span>
                                                    <span><i class="fas fa-clock text-burgundy"></i> {{ $undertaking->screening_time }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="seal-info">
                                                    <div class="seal-number"><i class="fas fa-tag text-burgundy"></i> {{ $undertaking->seal_number_one }}</div>
                                                    <div class="seal-number"><i class="fas fa-tag text-burgundy"></i> {{ $undertaking->seal_number_two }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="staff-info">
                                                    <div><i class="fas fa-user text-burgundy"></i> {{ $undertaking->loader->loader_name ?? 'N/A' }}</div>
                                                    <div><i class="fas fa-user-tie text-burgundy"></i> {{ $undertaking->operator->operator_name ?? 'N/A' }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($undertaking->image)
                                                    <a href="{{ $undertaking->image }}"
                                                       class="btn btn-outline custom-btn-outline"
                                                       target="_blank">
                                                        <i class="fas fa-image"></i> View
                                                    </a>

                                                @else
                                                    <span class="text-muted">No image</span>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="d-flex gap-2">
                                                    <form action="{{ route('undertakings.destroy', $undertaking->id) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn custom-btn-danger"
                                                                onclick="return confirm('Are you sure?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert custom-alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <span>No undertakings found for this flight</span>
                </div>
            @endif
        </div>
    @endif
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">{{ __('lang.confirm_delete') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ __('lang.are_you_sure_delete_message') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('lang.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-danger">{{ __('lang.delete') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    :root {
        --burgundy: #831116;
        --burgundy-light: #f8e5e6;
        --burgundy-hover: #9a1519;
    }

    /* Card Styles */
    .custom-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
    }

    .car-header {
        background-color: var(--burgundy-light);
        padding: 1rem;
        border-bottom: 2px solid var(--burgundy);
        color: var(--burgundy);
    }

    /* Table Styles */
    .custom-table {
        margin: 0;
    }

    .custom-table thead tr {
        background-color: #f8f9fa;
    }

    .custom-table th {
        color: var(--burgundy);
        font-weight: 600;
        padding: 1rem;
        border-bottom: 2px solid var(--burgundy);
    }

    .custom-table td {
        padding: 1rem;
        vertical-align: middle;
    }

    .custom-table tbody tr:hover {
        background-color: var(--burgundy-light);
    }

    /* Info Groups */
    .info-group, .seal-info, .staff-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .info-group span, .seal-number, .staff-info div {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .text-burgundy {
        color: var(--burgundy);
    }

    /* Buttons */
    .custom-btn-outline {
        color: var(--burgundy);
        border: 1px solid var(--burgundy);
        padding: 0.4rem 1rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .custom-btn-outline:hover {
        background-color: var(--burgundy);
        color: white;
    }

    .custom-btn-danger {
        background-color: var(--burgundy);
        color: white;
        border: none;
        padding: 0.4rem 1rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .custom-btn-danger:hover {
        background-color: var(--burgundy-hover);
        transform: translateY(-1px);
    }

    /* Alert */
    .custom-alert {
        background-color: var(--burgundy-light);
        border-left: 4px solid var(--burgundy);
        color: var(--burgundy);
        padding: 1rem;
        border-radius: 6px;
    }

    /* Select2 Customization */
    .select2-container--bootstrap-5 .select2-selection {
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 0.5rem;
    }

    .select2-container--bootstrap-5 .select2-selection:focus {
        border-color: var(--burgundy);
        box-shadow: 0 0 0 0.25rem rgba(131, 17, 22, 0.25);
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: var(--burgundy) !important;
    }

    /* Employee Name */
    .employee-name {
        font-weight: 500;
        color: #2c3e50;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }

        .custom-table {
            font-size: 0.9rem;
        }

        .custom-btn-outline {
            padding: 0.3rem 0.8rem;
            font-size: 0.9rem;
        }
    }

    @media print {
        .btn, form, .card-header button {
            display: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $('#flight_id').select2({
        theme: 'bootstrap-5',
        width: '100%',
        containerCssClass: "select2--large",
        dropdownCssClass: "select2--large",
    });
});
</script>
@endpush
@endsection
