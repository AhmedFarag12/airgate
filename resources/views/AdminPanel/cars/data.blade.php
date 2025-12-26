@extends('AdminPanel.app')
@section('content')
<div class="card shadow-sm hover-shadow transition-all">
    <div class="card-header custom-bg-primary text-white py-3 rounded-top">
        <div class="d-flex align-items-center">
            <i class="fas fa-car-side fa-lg me-2"></i>
            <h5 class="card-title mb-0 flex-grow-1 mx-2">{{ __('lang.car_details') }}</h5>
            @if($request->has('flight_id'))
                <a href="{{ route('cars.data', $car->id) }}" class="btn btn-light btn-sm">
                    <i class="fas fa-sync-alt me-1"></i> {{ __('lang.change_flight') }}
                </a>
            @endif
        </div>
    </div>

    <div class="card-body p-4">
        @if(!$request->has('flight_id'))
            <form action="{{ route('cars.data', $car->id) }}" method="GET" class="mb-4">
                <div class="row align-items-end g-3">
                    <div class="col-md-8">
                        <div class="form-group position-relative">
                            <label for="flight_id" class="form-label custom-text-primary">
                                <i class="fas fa-plane me-1 mx-2"></i>
                                {{ __('lang.select_flight') }}
                            </label>
                            <select name="flight_id" id="flight_id" class="form-select form-select-lg shadow-sm" required>
                                <option value="">{{ __('lang.select_flight') }}</option>
                                @foreach($flights as $flight)
                                    <option value="{{ $flight->id }}" class="py-2">
                                        {{ $flight->flight_number }} - {{ \Carbon\Carbon::parse($flight->flight_date)->format('d M Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn custom-btn-primary btn-lg w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-search mx-2"></i>
                            <span>{{ __('lang.search') }}</span>
                        </button>
                    </div>
                </div>
            </form>
        @endif

        @if($request->has('flight_id'))
            <div class="table-responsive rounded">
                <table class="table table-hover align-middle mb-0 bg-white">
                    <thead class="custom-bg-light">
                        <tr>
                            <th class="py-3 text-dark">{{ __('lang.car_info') }}</th>
                            <th class="py-3 text-dark">{{ __('lang.flight') }}</th>
                            <th class="py-3 custom-text-primary">{{ __('lang.total_passengers') }}</th>
                            <th class="py-3 custom-text-primary">{{ __('lang.total_weight') }}</th>
                            <th class="py-3 custom-text-primary">{{ __('lang.total_pieces') }}</th>
                            <th class="py-3 text-dark">{{ __('lang.received_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($carPassengers) && count($carPassengers) > 0)
                            <tr class="align-middle hover-bg-light transition-all">
                                <td>
                                    <div class="d-flex align-items-center px-2">
                                        <div class="avatar me-3 bg-primary bg-opacity-10 p-3 rounded-circle">
                                            <i class="fas fa-car-side fa-lg custom-text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold text-dark">{{ $car->name }}</h6>
                                            <small class="text-muted">ID: {{ $car->id }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex flex-column px-2">
                                        <span class="fw-bold text-dark mb-1">{{ isset($flight) ? $flight->flight_number : '-' }}</span>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-plane-departure text-muted me-1"></i>
                                            <span class="text-muted">{{ $flight->airline->passport_id ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="px-2">
                                        <span class="fw-bold custom-text-primary fs-5">{{ $totalPassengers }}</span>
                                        <div class="text-muted small">passengers</div>
                                    </div>
                                </td>

                                <td>
                                    <div class="px-2">
                                        <span class="fw-bold custom-text-primary fs-5">{{ number_format($totalWeight, 1) }}</span>
                                        <div class="text-muted small">kg</div>
                                    </div>
                                </td>

                                <td>
                                    <div class="px-2">
                                        <span class="fw-bold custom-text-primary fs-5">{{ $totalPieces }}</span>
                                        <div class="text-muted small">pieces</div>
                                    </div>
                                </td>

                                <td>
                                    <div class="px-2">
                                        @if(isset($vehicle) && $vehicle->is_received)
                                            <div class="d-inline-flex align-items-center custom-bg-success text-white px-3 py-2 rounded-pill">
                                                <i class="fas fa-check-circle me-2"></i>
                                                <span>{{ $vehicle->created_at->format('d M Y H:i') }}</span>
                                            </div>
                                        @else
                                            <div class="d-inline-flex align-items-center custom-bg-warning text-white px-3 py-2 rounded-pill">
                                                <i class="fas fa-clock me-2"></i>
                                                <span>{{ __('lang.pending') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                                        <p class="mb-0">{{ __('lang.no_records_found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<style>
/* Custom Colors Based on #831116 */
.custom-bg-primary {
    background-color: #831116;
}

.custom-text-primary {
    color: #831116;
}

.custom-btn-primary {
    background-color: #831116;
    color: white;
    border: none;
}

.custom-btn-primary:hover {
    background-color: #6a0e12;
    color: white;
}

.custom-bg-success {
    background-color: #2c6e3c;
}

.custom-bg-warning {
    background-color: #c17d10;
}

.custom-bg-light {
    background-color: #f8f4f4;
}

/* Hover Effects */
.hover-shadow:hover {
    box-shadow: 0 .5rem 1rem rgba(131, 17, 22, 0.15)!important;
}

.transition-all {
    transition: all 0.3s ease;
}

.hover-bg-light:hover {
    background-color: rgba(131, 17, 22, 0.03)!important;
}

/* Form Styling */
.form-select-lg {
    min-height: 50px;
    border: 1px solid #e0e0e0;
}

.form-select-lg:focus {
    border-color: rgba(131, 17, 22, 0.25);
    box-shadow: 0 0 0 0.25rem rgba(131, 17, 22, 0.15);
}

/* Card Styling */
.card {
    border: none;
    border-radius: 1rem;
    overflow: hidden;
}

/* Table Styling */
.table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    border-bottom: 2px solid rgba(131, 17, 22, 0.1);
}

.table td {
    border-bottom: 1px solid rgba(131, 17, 22, 0.05);
}

/* Utils */
.rounded-pill {
    border-radius: 50rem!important;
}

.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}

.fs-5 {
    font-size: 1.25rem!important;
}

/* Button Hover States */
.btn-light:hover {
    background-color: #fff;
    color: #831116;
}

/* Form Focus States */
.form-control:focus, .form-select:focus {
    border-color: rgba(131, 17, 22, 0.25);
    box-shadow: 0 0 0 0.25rem rgba(131, 17, 22, 0.15);
}

</style>
@endsection
