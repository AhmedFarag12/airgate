<!--begin::Table-->
<table class="table table-bordered table table-striped table-row-bordered gy-5 gs-7 border rounded" id="employees-table" >
    <!--begin::Thead-->
    <thead>
        <tr class="fw-6 fw-semibold text-gray-600">
            <th class="min-w-250px">{{ __('lang.name') }}</th>
            <th>{{ __('lang.main_id') }}</th>
            <th>{{ __('lang.job') }}</th>
            <th>{{ __('lang.email') }}</th>
            <th>{{ __('lang.phone') }}</th>
            <th>{{ __('lang.code') }}</th>
            <th>{{ __('lang.status') }}</th>
            <th>{{ __('lang.created_at') }}</th>
            <th>{{ __('lang.actions') }}</th>
        </tr>
    </thead>
    <!--end::Thead-->
    <!--begin::Tbody-->
</table>
<!--end::Table-->



<link href="{{ asset('assets/css/jquery.dataTables.min.css" rel="stylesheet') }}"  type="text/css" />
<script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript">
    $(function() {
        $('#employees-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('employees.data') }}',
            columns: [
                { data: 'name', name: 'name' },
                { data: 'main_id', name: 'main_id' },
                { data: 'job_title', name: 'job_title' },
                { data: 'email', name: 'email' },
                { data: 'phone', name: 'phone' },
                { data: 'code', name: 'code' },
                { data: 'status', name: 'status' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
