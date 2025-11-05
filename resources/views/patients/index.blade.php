{{-- resources/views/patients/index.blade.php --}}
@extends('layouts.admission')

@section('content')
    {{-- Header & action button --}}
    <div class="row align-items-center justify-content-between mb-3">
        <div class="col">
            <h4 class="fw-bold">🏥 Patient Admission Management</h4>
            <p class="text-muted">Welcome to Admission! Manage admissions, beds, and doctor assignments.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('admission.patients.create') }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-user-plus me-2"></i>Admit New
            </a>
        </div>
    </div>

    {{-- Status filter buttons
    <div class="row mb-3">
        <div class="col">
            <div class="btn-group btn-group-sm" role="group" aria-label="Status filters">
                <a href="{{ route('admission.patients.index', ['status' => 'active']) }}"
                   class="btn btn-outline-secondary status-filter-btn {{ ($status ?? 'active') === 'active' ? 'filter-active' : '' }}">
                    Active
                </a>
                <a href="{{ route('admission.patients.index', ['status' => 'finished']) }}"
                   class="btn btn-outline-secondary status-filter-btn {{ ($status ?? '') === 'finished' ? 'filter-active' : '' }}">
                    Finished
                </a>
            </div>
        </div>
    </div> --}}

    {{-- Search box --}}
    <form method="GET" action="{{ route('admission.patients.index') }}" id="searchStatusForm" class="row g-2 align-items-center">
      <div class="col-8">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search patients by name or ID...">
      </div>
      <div class="col-2">
        <select name="status" class="form-select" onchange="document.getElementById('searchStatusForm').submit()">
          <option value="">All Status</option>
          @foreach($statuses ?? [] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-2">
        <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
      </div>
    </form>

    {{-- Patients table --}}
    <div class="table-responsive">
        <table class="table align-middle table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Admission IDs</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Bed</th>
                    <th>Admission Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="patients-table-body">
                @forelse($patients as $patient)
                    @php
                        $admissions = \App\Models\AdmissionDetail::where('patient_id', $patient->patient_id)
                            ->orderBy('admission_date', 'desc')
                            ->get();

                        // Check if the patient is a main account
                        $dataFound = \App\Models\User::where('patient_id', $patient->patient_id)->first();
                        $isMainAccount = $dataFound && $dataFound->partnered === null;
                    @endphp
                    <tr>
                        <td>
                            @foreach($admissions as $admission)
                                <span class="badge bg-primary me-1">
                                    <i class="fas fa-file-medical me-1"></i>
                                    ADM-{{ str_pad($admission->admission_id, 6, '0', STR_PAD_LEFT) }}
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <span class="fw-bold">
                                <i class="fas fa-hospital-user me-1 text-primary"></i>
                                {{ $patient->patient_first_name }} {{ $patient->patient_last_name }}
                                @if($isMainAccount)
                                    <span class="badge bg-info text-dark ms-2">(main)</span>
                                @elseif(!$isMainAccount)
                                    <span class="badge bg-secondary text-white ms-2">(return)</span>
                                @endif
                            </span>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-id-card me-1"></i>
                                PID-{{ str_pad($patient->patient_id, 6, '0', STR_PAD_LEFT) }}
                            </small>
                        </td>

                        <td>
                            @if($patient->admissionDetail?->doctor?->doctor_name)
                                <i class="fas fa-user-md me-1"></i>
                                {{ $patient->admissionDetail->doctor->doctor_name }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($patient->admissionDetail?->bed_number)
                                <i class="fas fa-bed me-1"></i>
                                Bed {{ $patient->admissionDetail->bed_number }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($patient->admissionDetail?->admission_date)
                                <span class="admission-date" title="{{ $patient->admissionDetail->admission_date->format('F j, Y g:i A') }}">
                                    {{ $patient->admissionDetail->admission_date->diffForHumans() }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badge = match(strtolower($patient->status)) {
                                    'active'    => 'bg-success',
                                    'finished' => 'bg-primary',
                                    'pending'   => 'bg-warning',
                                    default     => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge text-white {{ $badge }}">
                                {{ ucfirst($patient->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admission.patients.show', $patient->patient_id) }}" class="btn btn-sm btn-primary action-btn">
                                <i class="fa-solid fa-eye me-2"></i>View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No patients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Remove DataTables JS and pagination --}}

    @if ($patients->hasPages())
      <div class="card-footer bg-white border-0 rounded-bottom-3 py-3">
        {{ $patients->withQueryString()->links() }}
      </div>
    @endif

    <style>
        .avatar-circle {
            width: 32px;
            height: 32px;
            background-color: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .avatar-circle i {
            color: #0d6efd;
        }
        
        .admission-date {
            color: #4d80c5; /* Slightly less bright blue */
            cursor: pointer;
            font-weight: normal;
            transition: color 0.2s ease;
        }
        
        .admission-date:hover {
            color: #0d6efd; /* Brighter blue on hover */
        }
        
        .patient-row:hover {
            background-color: rgba(13, 110, 253, 0.04);
        }
        
        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: all 0.2s ease;
        }
        
        .badge {
            padding: 0.5em 0.75em;
        }
        
        /* Enhanced Search Styling */
        .search-wrapper {
            position: relative;
        }
        
        .input-group {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .input-group .form-control {
            height: 50px;
            font-size: 1rem;
            border-color: #e9ecef;
        }
        
        .input-group .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
        
        .input-group-text {
            border-color: #e9ecef;
        }
        
        .search-btn {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            transition: all 0.2s ease;
        }
        
        .search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.2);
        }
        
        .form-control::placeholder {
            color: #adb5bd;
            font-style: italic;
        }

        /* status filter buttons */
        .status-filter-btn {
            min-width: 72px;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .status-filter-btn.filter-active {
            background: linear-gradient(180deg,#0b5ed7 0,#0d6efd 100%);
            color: #fff;
            border-color: #0b5ed7;
            box-shadow: 0 8px 24px rgba(13,110,253,0.18);
            transform: translateY(-2px);
        }
 
         /* Make status badges interactive */
         .status-filter {
             cursor: pointer;
             transition: transform 0.12s ease, box-shadow 0.12s ease;
         }
         .status-filter:hover {
             transform: translateY(-2px);
             box-shadow: 0 6px 14px rgba(0,0,0,0.08);
         }
         /* Visual indicator for the currently applied status filter (badges) */
         .badge-filter-active {
             outline: 2px solid rgba(13,110,253,0.12);
             box-shadow: 0 6px 18px rgba(13,110,253,0.12);
             transform: translateY(-1px);
         }

        /* Row highlight for selected status (uses table[data-current-status]) */
        #myTable[data-current-status="active"] tbody tr[data-status="active"] {
            background-color: rgba(25, 135, 84, 0.06);
        }
        #myTable[data-current-status="finished"] tbody tr[data-status="finished"] {
            background-color: rgba(13, 110, 253, 0.06);
        }

        .badge.bg-primary {
            font-size: 0.85em;
            font-weight: 500;
        }
    </style>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    $('#patient-search').on('keyup', function() {
        let search = $(this).val();
        let status = $('input[name="status"]').val();

        $.ajax({
            url: "{{ route('admission.patients.index') }}",
            type: "GET",
            data: { search: search, status: status },
            success: function(response) {
                // Replace only the table body
                $('#patients-table-body').html(
                    $(response).find('#patients-table-body').html()
                );
            }
        });
    });
});
</script>
@endsection
