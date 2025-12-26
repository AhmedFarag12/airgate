<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.name') }}</th>
            <th class="min-w-250px">{{ __('lang.type') }}</th>
            <th class="min-w-250px">{{ __('lang.Truck_code') }}</th>
            <th class="min-w-250px">{{ __('lang.driver_id') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
            <th class="min-w-150px">{{ __('lang.View Data') }}</th>

        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ($cars as $car)
            <tr>
                <td>
                    <span class="badge badge-light-success fs-7 fw-bold">{{ $car->name }}</span>
                </td>


                <td>
                    <span class="">{{ $car->car_type }}</span>
                </td>
                <td>
                    <span class="">{{ $car->truck_code }}</span>
                </td>
                <td>
                    <span class="">{{ $car->driver_id }}</span>
                </td>

                <td>
                    @if (auth()->user()->can('update cars'))
                        <a href="{{ route('cars.edit', $car->id) }}" class="btn btn-sm btn-light me-2">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    @endif
                    @if (auth()->user()->can('delete cars'))
                        <button class="btn btn-sm btn-light-danger delete-btn"
                            data-url="{{ route('cars.destroy', $car->id) }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    @endif
                </td>

                <td>
                    <a href="{{ route('cars.data', $car->id) }}" class="btn btn-sm btn-light-primary">
                        {{ __('lang.View_Data') }}
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
    <!--end::Tbody-->
</table>
<!--end::Table-->


<script>
    $(document).ready(function() {
        $('#kt_datatable_dom_positioning').dataTable({
            "searching": true,
            "ordering": true,
            responsive: true,
        });
    });
</script>
