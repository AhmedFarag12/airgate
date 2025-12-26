@extends('AdminPanel.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">{{ __('lang.messages_list') }}</h2>

    <!-- جدول لعرض الرسائل -->
    <table id="kt_datatable_dom_positioning" class="table table-striped table-bordered table-hover align-middle">
        <!-- رأس الجدول -->
        <thead class="table-light">
            <tr class="fw-bold text-center">
                <th class="min-w-250px">{{ __('lang.message') }}</th>
                <th class="min-w-150px">{{ __('lang.employee') }}</th>
                <th class="min-w-150px">{{ __('lang.flight') }}</th>
                <th class="min-w-150px">{{ __('lang.created_at') }}</th>
                <th class="min-w-150px">{{ __('lang.seen') }}</th>
                <th class="min-w-150px">{{ __('lang.actions') }}</th>
            </tr>
        </thead>

        <!-- محتوى الجدول -->
        <tbody>
            @foreach ($messages as $message)
                <tr>
                    <!-- الرسالة -->
                    <td>
                        <span class="badge badge-light-success fs-7 fw-bold">{{ $message->message }}</span>
                    </td>

                    <!-- اسم الموظف -->
                    <td>
                        <span class="text-muted">{{ $message->employee ? $message->employee->name : '-' }}</span>
                    </td>

                    <!-- رقم الرحلة -->
                    <td>
                        {{ $message->flight ? $message->flight->flight_number : '-' }}
                    </td>

                    <!-- تاريخ الإنشاء -->
                    <td class="text-center">{{ $message->created_at->format('Y-m-d H:i') }}</td>

                    <!-- حالة المشاهدة والإجراء -->
                    <td class="text-center">
                        @if (!$message->seen)
                            <form method="POST" action="{{ route('messages.update-seen', $message->id) }}" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-sm btn-primary">
                                    {{ __('lang.mark_as_seen') }}
                                </button>
                            </form>
                        @else
                            <span class="text-muted">{{ __('lang.already_seen') }}</span>
                        @endif
                    </td>

                    <!-- إجراءات الحذف -->
                    <td class="text-center">
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                data-id="{{ $message->id }}">
                            {{ __('lang.delete') }}
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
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

<!-- إضافة DataTable -->
<script>
    $(document).ready(function() {
        $('#kt_datatable_dom_positioning').DataTable({
            "searching": true,
            "ordering": true,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/{{ app()->getLocale() }}.json"
            }
        });

        // Handle delete button click
        $('#deleteModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var messageId = button.data('id'); // Extract the message ID
            var actionUrl = "{{ url('/messages') }}/" + messageId; // Construct the delete URL
            $('#deleteForm').attr('action', actionUrl); // Set the form action
        });
    });
</script>
@endsection
