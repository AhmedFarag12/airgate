<!--begin::Table-->
<table id="kt_datatable_dom_positioning" class="table table-striped table-row-bordered gy-5 gs-7 border rounded">
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.flight_number') }}</th>
            <th class="min-w-100px">{{ __('lang.flight_date') }}</th>
            <th class="min-w-100px">{{ __('lang.time') }}</th>
            <th class="min-w-100px">{{ __('lang.passengers') }}</th>
            <th class="min-w-100px">{{ __('lang.status') }}</th>
            <th class="min-w-150px">{{ __('lang.actions') }}</th>
            <th class="min-w-150px">{{ __('lang.View Passengers') }}</th>

        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
    <tbody>
        @foreach ($flights as $flight)
            <tr>
                <td>
                    {{ $flight->flight_number }}
                </td>

                <td>
                    {{ $flight->flight_date }}
                </td>
                <td>
                    {{ $flight->time }}
                </td>
                <td>
                    {{ $flight->passengers }}
                </td>

                <td>
                    <span
                        class="badge badge-{{ $flight->status ? 'light-success' : 'light-danger' }} fs-7 fw-bold">{{ $flight->status_label }}</span>
                </td>

                <td>
                    @if (auth()->user()->can('update flights') && in_array($flight->status, [0]))
                        <a href="{{ route('flights.edit', $flight->id) }}" class="btn btn-sm btn-light me-2">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    @endif

                    @if (auth()->user()->can('delete flights'))
                        <button class="btn btn-sm btn-light-danger delete-btn"
                            data-url="{{ route('flights.destroy', $flight->id) }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    @endif
                </td>

                <td>
                    <a href="{{ route('flights.passengers', $flight->id) }}" class="btn btn-sm btn-light-primary">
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
