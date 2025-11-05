{{-- resources/views/patient/disputes/index.blade.php --}}
@extends('layouts.patients')

@section('content')

<div class="container-fluid min-vh-100 d-flex flex-column">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="hdng mb-0">My Dispute Requests</h4>
            <p class="text-muted mb-0">Here is the history of your submitted billing disputes.</p>
        </div>
        <a href="{{ route('patient.billing') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Billing
        </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if($disputes->isEmpty())
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                <h5 class="text-muted">No disputes found.</h5>
                <p class="text-muted">You haven't submitted any billing disputes yet.</p>
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive" style="margin: 20px">
                    <table id="myTable" class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date Filed</th>
                                <th>Item Disputed</th>
                                <th>Amount</th>
                                <th>Adjusted</th>
                                <th>Reason</th>
                                <th>Message from biller</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($disputes as $dispute)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($dispute->datetime)->format('M d, Y') }}</td>
                                    <td>{{ $dispute->desc ?? 'N/A' }}</td>
                                    <td>₱{{ number_format($dispute->oldAmount ?? 0, 2) }}</td>
                                    <td>₱{{ number_format(($dispute->oldAmount ?? 0) - ($dispute->FinalAmount ?? 0), 2) }}</td>
                                    <td>{{ strlen($dispute->reason ?? '') > 20 ? substr($dispute->reason, 0, 20) . '...' : ($dispute->reason ?? 'N/A') }}</td>
                                    <td>
                                        <span style="cursor: pointer" 
                                              onclick="messages('{{ addslashes($dispute->messageFromBiller ?? '') }}')" 
                                              class="badge bg-primary text-capitalize">
                                            Show message
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        @php
                                            $badge = [
                                                'pending'   => 'warning',
                                                'approved'  => 'success',
                                                'rejected'  => 'danger',
                                                'cancelled' => 'secondary',
                                            ][$dispute->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $badge }} text-capitalize">{{ $dispute->status }}</span>
                                    </td>

                                    @php
                                        $date = \Carbon\Carbon::parse($dispute->datetime);
                                        $expired = $date->addMinutes(30)->isPast();
                                        $canCancel = $dispute->status === 'pending' && !$expired;
                                    @endphp

                                    <td class="text-center">
                                        @if($dispute->status === 'cancelled')
                                            <span class="badge bg-secondary">Cancelled</span>
                                        @else
                                            <button onclick="confirmDelete({{ $dispute->dispute_id }})"
                                                    class="btn btn-danger btn-sm"
                                                    {{ $canCancel ? '' : 'disabled' }}>
                                                <i class="fas fa-times me-1"></i> Cancel
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Hidden form for cancellation -->
<form id="disputeForm" method="POST" action="{{ route('patient.disputes.cancel') }}">
    @csrf
    <input type="hidden" id="disputeID" name="disputeID">
</form>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if(!$disputes->isEmpty())
    var table = $('#myTable').DataTable({
        dom: '<"top d-flex justify-content-between align-items-center mb-3"fB>rt' +
             '<"bottom d-flex justify-content-between align-items-center mt-3"i p>',
        buttons: [
            {
                className: 'd-none',
                extend: 'csv',
                text: '<i class="fa-solid fa-file-csv"></i> CSV',
                enabled: false
            },
            {
                className: 'd-none',
                extend: 'excel',
                text: '<i class="fa-solid fa-file-excel"></i> Excel',
                enabled: false   
            }
        ],
        order: [[0, 'desc']], // Sort by date (newest first)
        pageLength: 10
    });
    @endif

    function confirmDelete(disputeId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This dispute will be cancelled and cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'No, keep it',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                deleteDispute(disputeId);
            }
        });
    }

    function messages(msg) {
        if (msg == "" || msg == null) {
            msg = "No message from biller yet.";
        }
        Swal.fire({
            title: 'Message from Biller',
            text: msg,
            icon: 'info',
            confirmButtonText: 'Close'
        });
    }

    function deleteDispute(id) {
        document.getElementById('disputeID').value = id;
        document.getElementById('disputeForm').submit();
    }
</script>
@endpush