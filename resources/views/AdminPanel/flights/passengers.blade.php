@extends('AdminPanel.app')

@section('content')
    <div class="container mt-5">
        <!-- Title -->
        <div class="text-center mb-4">
            <h1 class="font-weight-bold text-danger">{{ __('lang.Passengers_On_Flight') }}</h1>
            <h2 class="text-secondary">{{ __('lang.flight_number') }}: <span class="text-primary">{{ $flight->flight_number }}</span></h2>
        </div>

        <!-- Summary Section -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-muted">{{ __('lang.Total_Passengers') }}</h5>
                        <p class="display-6 text-primary">{{ $passengers->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-muted">{{ __('lang.Total_Luggage_Pieces') }} </h5>
                        <p class="display-6 text-success">{{ $totalPieces }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-muted">{{ __('lang.Total_Luggage_Weight') }} </h5>
                        <p class="display-6 text-danger">{{ $totalWeight }} kg</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Passengers Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 font-weight-bold">{{ __('lang.passengers') }}</h4>
            </div>
            <div class="card-body">
                <table id="kt_datatable_dom_positioning" class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>{{ __('lang.passport_id') }}</th>
                            <th>{{ __('lang.total Weight') }}</th>
                            <th>{{ __('lang.number_of_pieces') }}</th>
                            <th>{{ __('lang.luggages') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($passengers as $passenger)
                            <tr class="text-center">
                                <td>{{ $passenger->passport_id }}</td>
                                <td>{{ $passenger->total_weight }} kg</td>
                                <td>{{ $passenger->number_of_pieces }}</td>
                                <td>
                                    @if ($passenger->luggage->count() > 0)
                                        <ul class="list-unstyled mb-0">
                                            @foreach ($passenger->luggage as $luggage)
                                                <li>{{ $luggage->tag }} - {{ $luggage->total_weight }} kg</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">{{ __('lang.No_luggages') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-4 text-center">
            <a href="{{ route('flights.index') }}" class="btn btn-secondary btn-lg">Back to Flights</a>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#kt_datatable_dom_positioning').dataTable({
                "searching": true,
                "ordering": true,
                "responsive": true,
            });
        });
    </script>
@endsection
