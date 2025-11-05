@forelse($patients as $patient)
    @php
        $admissions = \App\Models\AdmissionDetail::where('patient_id', $patient->patient_id)
            ->orderBy('admission_date', 'desc')
            ->get();
    @endphp
    <tr>
        <td>
            <span class="fw-bold">
                <i class="fas fa-hospital-user me-1 text-primary"></i>
                {{ $patient->patient_first_name }} {{ $patient->patient_last_name }}
            </span>
            <br>
            <small class="text-muted">
                <i class="fas fa-id-card me-1"></i>
                PID-{{ str_pad($patient->patient_id, 6, '0', STR_PAD_LEFT) }}
            </small>
        </td>
        <td>
            @foreach($admissions as $admission)
                <span class="badge bg-primary me-1">
                    <i class="fas fa-file-medical me-1"></i>
                    ADM-{{ str_pad($admission->admission_id, 6, '0', STR_PAD_LEFT) }}
                </span>
            @endforeach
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